<?php
session_start();
require 'db.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get current user
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$current_user = $result->fetch_assoc();

// Check if user is admin
$is_admin = ($current_user['username'] === 'admin');

// Handle form submissions
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle new post
    if (isset($_POST['title'])) {
        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $excerpt = trim($_POST['excerpt'] ?? '');
        $category_ids = $_POST['categories'] ?? [];
        $featured_image = '';

        // Handle file upload
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
            $target_dir = "../uploads/";
            $filename = uniqid() . '_' . basename($_FILES["featured_image"]["name"]);
            $target_file = $target_dir . $filename;
            
            if (move_uploaded_file($_FILES["featured_image"]["tmp_name"], $target_file)) {
                $featured_image = "uploads/" . $filename;
            }
        }

        // Insert post
        $stmt = $conn->prepare("INSERT INTO posts (title, content, excerpt, featured_image, author_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $content, $excerpt, $featured_image, $user_id);
        
        if ($stmt->execute()) {
            $post_id = $conn->insert_id;
            $success = "Post published successfully!";
            
            // Insert categories
            foreach ($category_ids as $category_id) {
                $stmt = $conn->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (?, ?)");
                $stmt->bind_param("ii", $post_id, $category_id);
                $stmt->execute();
            }
            
            header("Location: dashboard.php?success=Post+published+successfully");
            exit;
        } else {
            $error = "Error creating post: " . $conn->error;
        }
    }
}

// Handle post deletion
if (isset($_GET['delete'])) {
    $post_id = intval($_GET['delete']);
    
    // Verify ownership
    if ($is_admin) {
        $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $success = "Post deleted successfully!";
    } else {
        $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND author_id = ?");
        $stmt->bind_param("ii", $post_id, $user_id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            $success = "Post deleted successfully!";
        } else {
            $error = "You can only delete your own posts";
        }
    }
    
    header("Location: dashboard.php?success=Post+deleted+successfully");
    exit;
}

// Get posts for display
if ($is_admin) {
    $posts = $conn->query("
        SELECT p.*, u.full_name as author_name 
        FROM posts p
        JOIN users u ON p.author_id = u.id
        ORDER BY p.created_at DESC
    ")->fetch_all(MYSQLI_ASSOC);
} else {
    $stmt = $conn->prepare("
        SELECT p.*, u.full_name as author_name 
        FROM posts p
        JOIN users u ON p.author_id = u.id
        WHERE p.author_id = ?
        ORDER BY p.created_at DESC
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Check for success message in URL
if (isset($_GET['success'])) {
    $success = urldecode($_GET['success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Bugwere Kingdom</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #013220;
            --secondary: #d4af37;
            --light: #f8f9fa;
            --dark: #212529;
            --danger: #dc3545;
            --success: #28a745;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--primary), #025a30);
            color: white;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-container {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        
        .sidebar {
            width: 250px;
            background: var(--dark);
            color: white;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu li a:hover {
            background: rgba(255,255,255,0.1);
            color: var(--secondary);
        }
        
        .sidebar-menu li.active a {
            background: var(--primary);
        }
        
        .main-content {
            flex: 1;
            padding: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            overflow: hidden;
        }
        
        .card-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        textarea.form-control {
            min-height: 200px;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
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
        
        .btn-danger {
            background: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: var(--success);
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: var(--danger);
            border: 1px solid #f5c6cb;
        }
        
        .post-list {
            list-style: none;
            padding: 0;
        }
        
        .post-item {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .post-item:last-child {
            border-bottom: none;
        }
        
        .post-info h3 {
            margin: 0;
            color: var(--primary);
        }
        
        .post-meta {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }
        
        .post-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .category-checkboxes {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 1rem 0;
        }
        
        .category-checkbox {
            display: flex;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .user-info i {
            color: var(--secondary);
        }
        
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
            }
            
            .post-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>Bugwere Kingdom Admin</h1>
        <div class="user-info">
            <i class="fas fa-user"></i>
            <span><?php echo htmlspecialchars($current_user['full_name']); ?></span>
            <a href="logout.php" class="btn btn-secondary" style="margin-left: 1rem;">Logout</a>
        </div>
    </header>
    
    <div class="admin-container">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li class="active"><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="posts.php"><i class="fas fa-newspaper"></i> All Posts</a></li>
                <li><a href="../blog.php" target="_blank"><i class="fas fa-eye"></i> View Blog</a></li>
                <?php if ($is_admin): ?>
                <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                <?php endif; ?>
            </ul>
        </aside>
        
        <main class="main-content">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>Create New Post</h2>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="title">Post Title</label>
                            <input type="text" id="title" name="title" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="excerpt">Excerpt (Brief Summary)</label>
                            <textarea id="excerpt" name="excerpt" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="content">Content</label>
                            <textarea id="content" name="content" class="form-control" rows="10" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="featured_image">Featured Image</label>
                            <input type="file" id="featured_image" name="featured_image" class="form-control">
                        </div>
                        
                        <div class="form-group">
                            <label>Categories</label>
                            <div class="category-checkboxes">
                                <?php foreach ($categories as $category): ?>
                                    <div class="category-checkbox">
                                        <input type="checkbox" name="categories[]" value="<?php echo $category['id']; ?>" id="cat-<?php echo $category['id']; ?>">
                                        <label for="cat-<?php echo $category['id']; ?>" style="margin-left: 0.5rem;"><?php echo htmlspecialchars($category['name']); ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Publish Post</button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2>Recent Posts</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($posts)): ?>
                        <p>No posts found. Create your first post above.</p>
                    <?php else: ?>
                        <ul class="post-list">
                            <?php foreach ($posts as $post): ?>
                                <li class="post-item">
                                    <div class="post-info">
                                        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                                        <p class="post-meta">
                                            By <?php echo htmlspecialchars($post['author_name']); ?> | 
                                            <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                            <?php if ($post['created_at'] != $post['updated_at']): ?>
                                                (Updated <?php echo date('M j, Y', strtotime($post['updated_at'])); ?>)
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="post-actions">
                                        <a href="../single-post.php?id=<?php echo $post['id']; ?>" class="btn btn-primary" target="_blank">View</a>
                                        <a href="?delete=<?php echo $post['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>