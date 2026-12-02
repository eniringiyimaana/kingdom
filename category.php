<?php
include 'db.php';

if (!isset($_GET['slug'])) {
    header('Location: blog.php');
    exit;
}

$slug = $_GET['slug'];

// Get category info
$stmt = $conn->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: blog.php');
    exit;
}

// Get posts in this category
$stmt = $conn->prepare("
    SELECT p.*, u.full_name as author_name
    FROM posts p
    JOIN users u ON p.author_id = u.id
    JOIN post_categories pc ON p.id = pc.post_id
    JOIN categories c ON pc.category_id = c.id
    WHERE c.slug = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$slug]);
$posts = $stmt->fetchAll();

// Get all categories for sidebar
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head-content.php'; ?>
    <title><?php echo htmlspecialchars($category['name']); ?> | Bugwere Kingdom Blog</title>
</head>
<body>
    <?php include 'header.php'; ?>
    <?php include 'nav.php'; ?>

    <div class="container">
        <div class="blog-container">
            <main>
                <h2>Category: <?php echo htmlspecialchars($category['name']); ?></h2>
                
                <?php if (empty($posts)): ?>
                    <p>No posts in this category yet.</p>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <article class="blog-post">
                            <?php if (!empty($post['featured_image'])): ?>
                                <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                                     alt="<?php echo htmlspecialchars($post['title']); ?>" 
                                     class="featured-image">
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                            <p class="post-meta">
                                Posted by <?php echo htmlspecialchars($post['author_name']); ?> 
                                on <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                            </p>
                            <?php if (!empty($post['excerpt'])): ?>
                                <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
                            <?php endif; ?>
                            <a href="single-post.php?id=<?php echo $post['id']; ?>" class="read-more">Read More →</a>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </main>

            <aside class="sidebar">
                <h3>Categories</h3>
                <ul class="category-list">
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="category.php?slug=<?php echo htmlspecialchars($cat['slug']); ?>" 
                               <?php if ($cat['id'] == $category['id']) echo 'style="color: var(--primary-color); font-weight: bold;"'; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>