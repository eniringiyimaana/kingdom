<?php
session_start();
require 'db.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Authentication and Authorization
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$is_admin = ($_SESSION['username'] === 'admin');

// Check if post ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: posts.php?error=Invalid+post+ID');
    exit;
}

$post_id = intval($_GET['id']);

// Fetch the post to edit
$stmt = $conn->prepare("
    SELECT p.*, GROUP_CONCAT(pc.category_id) as category_ids 
    FROM posts p
    LEFT JOIN post_categories pc ON p.id = pc.post_id
    WHERE p.id = ?
    GROUP BY p.id
");

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

// Verify post exists and user has permission
if (!$post) {
    header('Location: posts.php?error=Post+not+found');
    exit;
}

if (!$is_admin && $post['author_id'] != $_SESSION['user_id']) {
    header('Location: posts.php?error=You+can+only+edit+your+own+posts');
    exit;
}

// Fetch all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $title = trim($_POST['title']);
    $excerpt = trim($_POST['excerpt']);
    $content = trim($_POST['content']);
    $category_ids = isset($_POST['categories']) ? $_POST['categories'] : [];
    $remove_image = isset($_POST['remove_image']);
    
    if (empty($title) || empty($content)) {
        $error = "Title and content are required";
    } else {
        // Handle file upload
        $featured_image = $post['featured_image']; // Keep existing by default
        
        if ($remove_image && !empty($post['featured_image'])) {
            // Remove existing image
            if (file_exists('../' . $post['featured_image'])) {
                unlink('../' . $post['featured_image']);
            }
            $featured_image = null;
        } elseif (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            // Upload new image
            $upload_dir = '../uploads/posts/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Validate image
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_info = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($file_info, $_FILES['featured_image']['tmp_name']);
            
            if (in_array($mime_type, $allowed_types)) {
                $file_ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
                $file_name = 'post_' . time() . '.' . $file_ext;
                $file_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $file_path)) {
                    // Delete old image if it exists
                    if (!empty($post['featured_image']) && file_exists('../' . $post['featured_image'])) {
                        unlink('../' . $post['featured_image']);
                    }
                    $featured_image = 'uploads/posts/' . $file_name;
                } else {
                    $error = "Failed to upload image";
                }
            } else {
                $error = "Invalid image type. Only JPG, PNG, and GIF are allowed";
            }
        }
        
        if (!isset($error)) {
            // Update post in database
            $update_stmt = $conn->prepare("
                UPDATE posts 
                SET title = ?, excerpt = ?, content = ?, featured_image = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $update_stmt->bind_param("ssssi", $title, $excerpt, $content, $featured_image, $post_id);
            
            if ($update_stmt->execute()) {
                // Update categories
                $conn->query("DELETE FROM post_categories WHERE post_id = $post_id");
                
                if (!empty($category_ids)) {
                    $category_stmt = $conn->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (?, ?)");
                    foreach ($category_ids as $category_id) {
                        $category_id = intval($category_id);
                        $category_stmt->bind_param("ii", $post_id, $category_id);
                        $category_stmt->execute();
                    }
                }
                
                $_SESSION['success'] = "Post updated successfully";
                header("Location: edit_post.php?id=$post_id");
                exit;
            } else {
                $error = "Database error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post | Bugwere Kingdom Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #013220;
            --secondary: #d4af37;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary), #025a30);
            color: white;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .form-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
            font-family: inherit;
        }
        
        textarea {
            min-height: 200px;
            resize: vertical;
        }
        
        #content {
            min-height: 300px;
        }
        
        .image-preview {
            max-width: 300px;
            height: auto;
            margin-top: 10px;
            border-radius: 4px;
            display: block;
        }
        
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 10px;
        }
        
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #025a30;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: var(--danger);
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Edit Post</h1>
            <div>
                <a href="posts.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Posts
                </a>
            </div>
        </header>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['success']); ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Post Title*</label>
                    <input type="text" id="title" name="title" 
                           value="<?php echo htmlspecialchars($post['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="excerpt">Excerpt (Brief Summary)</label>
                    <textarea id="excerpt" name="excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="content">Content*</label>
                    <textarea id="content" name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="featured_image">Featured Image</label>
                    <input type="file" id="featured_image" name="featured_image" accept="image/jpeg, image/png, image/gif">
                    
                    <?php if (!empty($post['featured_image'])): ?>
                        <div style="margin-top: 15px;">
                            <p>Current Image:</p>
                            <img src="../<?php echo htmlspecialchars($post['featured_image']); ?>" class="image-preview">
                            <div style="margin-top: 10px;">
                                <input type="checkbox" id="remove_image" name="remove_image">
                                <label for="remove_image">Remove current image</label>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Categories</label>
                    <div class="checkbox-group">
                        <?php 
                        $post_categories = !empty($post['category_ids']) ? explode(',', $post['category_ids']) : [];
                        foreach ($categories as $category): 
                            $checked = in_array($category['id'], $post_categories) ? 'checked' : '';
                        ?>
                            <div class="checkbox-item">
                                <input type="checkbox" id="cat-<?php echo $category['id']; ?>" 
                                       name="categories[]" value="<?php echo $category['id']; ?>" <?php echo $checked; ?>>
                                <label for="cat-<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Post
                    </button>
                    <a href="posts.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Image preview functionality
        document.getElementById('featured_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const preview = document.querySelector('.image-preview');
                if (preview) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        preview.src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
    </script>
</body>
</html>