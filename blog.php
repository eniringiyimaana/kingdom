<?php
// Database connection and queries
require './admin/db.php';

$posts = $conn->query("
    SELECT p.*, u.full_name as author_name, 
           GROUP_CONCAT(c.name SEPARATOR ', ') as categories
    FROM posts p
    JOIN users u ON p.author_id = u.id
    LEFT JOIN post_categories pc ON p.id = pc.post_id
    LEFT JOIN categories c ON pc.category_id = c.id
    GROUP BY p.id
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | Bugwere Kingdom</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        

    
       /* ==========================================================================
   ROOT VARIABLES & BASE STYLES
   ========================================================================== */
:root {
    /* Color Palette */
    --primary-color: #013220;       /* Dark green */
    --primary-light: #025a30;       /* Lighter green */
    --secondary-color: #d4af37;     /* Gold */
    --secondary-light: #e8c252;     /* Lighter gold */
    --accent-color: #8b0000;        /* Dark red */
    --accent-light: #a52a2a;        /* Lighter red */
    --light-color: #f8f9fa;         /* Off-white */
    --dark-color: #212529;          /* Dark gray */
    --darker-color: #111;           /* Near black */
    --text-color: #333;             /* Primary text */
    --text-light: #f8f9fa;          /* Light text */
    --text-muted: #666;             /* Muted text */
    
    /* Spacing */
    --space-xs: 0.5rem;
    --space-sm: 1rem;
    --space-md: 1.5rem;
    --space-lg: 2rem;
    --space-xl: 3rem;
    
    /* Typography */
    --font-base: 1rem;
    --font-sm: 0.875rem;
    --font-lg: 1.125rem;
    --font-xl: 1.5rem;
    --font-xxl: 2rem;
    
    /* Borders & Shadows */
    --border-radius: 8px;
    --border-radius-sm: 4px;
    --box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    --box-shadow-lg: 0 5px 15px rgba(0,0,0,0.1);
    
    /* Transitions */
    --transition-fast: 0.2s ease;
    --transition-normal: 0.3s ease;
    --transition-slow: 0.5s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: var(--text-color);
    background-color: var(--light-color);
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ==========================================================================
   TYPOGRAPHY
   ========================================================================== */
h1, h2, h3, h4, h5, h6 {
    line-height: 1.2;
    margin-bottom: var(--space-sm);
}

h1 {
    font-size: var(--font-xxl);
    color: var(--secondary-color);
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

h2 {
    font-size: 1.8rem;
    color: var(--primary-color);
    padding-bottom: var(--space-xs);
    border-bottom: 2px solid var(--secondary-color);
}

h3 {
    color: var(--accent-color);
}

p {
    margin-bottom: var(--space-sm);
    font-size: var(--font-lg);
}

a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color var(--transition-normal);
}

a:hover {
    color: var(--accent-color);
}

/* ==========================================================================
   LAYOUT COMPONENTS
   ========================================================================== */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 var(--space-md);
    width: 100%;
}

.main-content {
    background-color: white;
    padding: var(--space-lg);
    margin-bottom: var(--space-lg);
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: transform var(--transition-normal), box-shadow var(--transition-normal);
}

.main-content:hover {
    transform: translateY(-5px);
    box-shadow: var(--box-shadow-lg);
}

/* ==========================================================================
   HEADER & NAVIGATION
   ========================================================================== */
.site-header {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: var(--text-light);
    padding: var(--space-lg) 0;
    text-align: center;
    position: relative;
    box-shadow: var(--box-shadow);
}

.header-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 var(--space-md);
}

.logo-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-lg);
    margin-bottom: var(--space-sm);
}

.logo {
    width: 80px;
    height: 80px;
    object-fit: contain;
    border-radius: 50%;
    border: 3px solid var(--secondary-color);
    box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
}

.site-nav {
    background-color: var(--dark-color);
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: var(--box-shadow);
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
}

.nav-link {
    color: var(--text-light);
    padding: var(--space-sm) var(--space-md);
    font-weight: 500;
    transition: all var(--transition-normal);
    position: relative;
}

.nav-link:hover {
    background-color: rgba(255,255,255,0.1);
    color: var(--secondary-color);
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: var(--secondary-color);
    transition: width var(--transition-normal);
}

.nav-link:hover::after {
    width: 70%;
}

/* ==========================================================================
   HERO SLIDER
   ========================================================================== */
.slider-container {
    position: relative;
    max-width: 100%;
    margin: 0 auto var(--space-lg);
    overflow: hidden;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow-lg);
}

.slide {
    display: none;
    position: relative;
}

.slide-image {
    width: 100%;
    height: 500px;
    object-fit: cover;
    display: block;
}

.slide-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.7));
    color: white;
    padding: var(--space-lg) var(--space-sm) var(--space-sm);
    text-align: center;
}

.slide-title {
    font-size: 1.8rem;
    margin-bottom: var(--space-xs);
    color: var(--secondary-color);
}

.slide-description {
    font-size: var(--font-lg);
    opacity: 0.9;
}

.slider-nav {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: var(--space-sm);
    margin-top: -22px;
    color: white;
    font-weight: bold;
    font-size: var(--font-xl);
    transition: var(--transition-normal);
    user-select: none;
    background-color: rgba(0,0,0,0.3);
    border-radius: 50%;
}

.slider-nav:hover {
    background-color: rgba(0,0,0,0.8);
    transform: scale(1.1);
}

.slider-next {
    right: var(--space-sm);
}

.slider-prev {
    left: var(--space-sm);
}

/* ==========================================================================
   CONTENT GRIDS
   ========================================================================== */
.grid {
    display: grid;
    gap: var(--space-md);
    margin-top: var(--space-md);
}

.events-grid {
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
}

.leadership-grid {
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: var(--space-lg);
}

.gallery-grid {
    grid-template-columns: repeat(4, 1fr);
}

/* ==========================================================================
   CARD COMPONENTS
   ========================================================================== */
.card {
    background: white;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    transition: transform var(--transition-normal);
}

.card:hover {
    transform: translateY(-5px);
}

.event-card .card-image {
    height: 200px;
}

.leader-card {
    text-align: center;
    padding: var(--space-lg);
}

.leader-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--secondary-color);
    margin: 0 auto var(--space-sm);
}

.leader-title {
    color: var(--primary-color);
    font-weight: 600;
    margin: var(--space-xs) 0;
}

.event-date {
    display: inline-block;
    background: var(--secondary-color);
    color: white;
    padding: var(--space-xs) var(--space-sm);
    border-radius: 20px;
    font-size: var(--font-sm);
    margin-bottom: var(--space-sm);
}

.gallery-item {
    height: 200px;
    border-radius: var(--border-radius);
    overflow: hidden;
    position: relative;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform var(--transition-normal);
}

.gallery-item:hover .gallery-image {
    transform: scale(1.05);
}

/* ==========================================================================
   FORM ELEMENTS
   ========================================================================== */
.newsletter-form {
    display: flex;
    max-width: 600px;
    margin: var(--space-md) auto 0;
}

.form-input {
    flex: 1;
    padding: var(--space-sm) var(--space-md);
    border: 1px solid #ddd;
    border-radius: var(--border-radius-sm) 0 0 var(--border-radius-sm);
    font-size: var(--font-base);
}

.form-button {
    background: var(--secondary-color);
    color: white;
    border: none;
    padding: 0 var(--space-lg);
    border-radius: 0 var(--border-radius-sm) var(--border-radius-sm) 0;
    cursor: pointer;
    transition: background var(--transition-normal);
}

.form-button:hover {
    background: var(--secondary-light);
}

/* ==========================================================================
   SOCIAL & UTILITY COMPONENTS
   ========================================================================== */
.social-links {
    display: flex;
    justify-content: center;
    gap: var(--space-lg);
    margin: var(--space-md) 0;
}

.social-link {
    color: var(--primary-color);
    background: var(--light-color);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: var(--transition-normal);
}

.social-link:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-3px);
}

.language-toggle {
    position: absolute;
    top: var(--space-sm);
    right: var(--space-sm);
}

.language-button {
    background: rgba(255,255,255,0.2);
    color: white;
    border: none;
    padding: var(--space-xs) var(--space-sm);
    border-radius: 20px;
    cursor: pointer;
    transition: var(--transition-normal);
}

.language-button:hover {
    background: var(--secondary-color);
}

/* ==========================================================================
   FOOTER
   ========================================================================== */
/* Footer Improvements */
        footer {
            background: linear-gradient(135deg, var(--dark-color), #111);
            color: var(--text-light);
            padding: 3rem 0 1.5rem;
            text-align: center;
            margin-top: auto;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: left;
            margin-bottom: 2rem;
        }
        
        .footer-column h3 {
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column li {
            margin-bottom: 0.8rem;
        }
        
        .footer-column a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-column a:hover {
            color: var(--secondary-color);
        }
        
        .copyright {
            opacity: 0.8;
            font-size: 0.9rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

/* ==========================================================================
   BLOG SPECIFIC STYLES
   ========================================================================== */
.blog-header {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white;
    padding: var(--space-xl) 0;
    text-align: center;
    margin-bottom: var(--space-lg);
}

.blog-container {
    display: grid;
    grid-template-columns: 70% 30%;
    gap: var(--space-lg);
    margin-bottom: var(--space-xl);
}

.blog-post {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    margin-bottom: var(--space-lg);
    overflow: hidden;
}

.post-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
}

.post-content {
    padding: var(--space-md);
}

.post-meta {
    color: var(--text-muted);
    font-size: var(--font-sm);
    margin-bottom: var(--space-sm);
    display: flex;
    gap: var(--space-md);
    align-items: center;
}

.post-meta i {
    margin-right: var(--space-xs);
    color: var(--secondary-color);
}

.post-categories {
    display: flex;
    flex-wrap: wrap;
    gap: var(--space-xs);
    margin: var(--space-sm) 0;
}

.read-more {
    display: inline-flex;
    align-items: center;
    gap: var(--space-xs);
    font-weight: 600;
    margin-top: var(--space-sm);
}

.blog-sidebar {
    display: flex;
    flex-direction: column;
    gap: var(--space-lg);
}

.sidebar-widget {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    padding: var(--space-md);
}

.category-list {
    list-style: none;
}

.category-item {
    margin-bottom: var(--space-xs);
}

.category-link {
    display: flex;
    align-items: center;
    gap: var(--space-xs);
    padding: var(--space-xs) 0;
}

.category-link i {
    color: var(--secondary-color);
}

.empty-state {
    background: white;
    padding: var(--space-lg);
    text-align: center;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
}

/* ==========================================================================
   ANIMATIONS
   ========================================================================== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animated {
    animation: fadeIn 0.6s ease forwards;
}

.delay-1 { animation-delay: 0.2s; }
.delay-2 { animation-delay: 0.4s; }
.delay-3 { animation-delay: 0.6s; }

/* ==========================================================================
   RESPONSIVE DESIGN
   ========================================================================== */
@media (max-width: 992px) {
    .gallery-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .logo-container {
        flex-direction: column;
        gap: var(--space-sm);
    }
    
    h1 {
        font-size: 1.8rem;
    }
    
    .nav-container {
        flex-direction: column;
        align-items: center;
    }
    
    .nav-link {
        padding: var(--space-sm);
        width: 100%;
        text-align: center;
    }
    
    .slide-image {
        height: 300px;
    }
    
    .main-content {
        padding: var(--space-md);
    }
    
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .footer-grid {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .blog-container {
        grid-template-columns: 1fr;
    }
    
    .post-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: var(--space-xs);
    }
}

@media (max-width: 576px) {
    .newsletter-form {
        flex-direction: column;
    }
    
    .form-input {
        border-radius: var(--border-radius-sm);
        margin-bottom: var(--space-xs);
    }
    
    .form-button {
        border-radius: var(--border-radius-sm);
        padding: var(--space-sm);
    }
    
    .gallery-grid {
        grid-template-columns: 1fr;
    }
}

    </style>
   
</head>
<body>
    <?php include './admin/header.php'; ?>
    <?php include './admin/nav.php'; ?>

    <header class="blog-header">
        <div class="container">
            <h1>Bugwere Kingdom Blog</h1>
            <p>Latest news and updates from our kingdom</p>
        </div>
    </header>

    <div class="container">
        <div class="blog-container">
            <main class="blog-main">
                <?php if (empty($posts)): ?>
                    <div class="empty-state">
                        <p>No blog posts yet. Please check back later.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <article class="blog-post">
                            <?php if (!empty($post['featured_image'])): ?>
                                <img src="<?= htmlspecialchars($post['featured_image']) ?>" 
                                     class="post-image" 
                                     alt="<?= htmlspecialchars($post['title']) ?>">
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <h2 class="post-title">
                                    <a href="single-post.php?id=<?= $post['id'] ?>">
                                        <?= htmlspecialchars($post['title']) ?>
                                    </a>
                                </h2>
                                
                                <div class="post-meta">
                                    <span class="post-author">
                                        <i class="fas fa-user"></i> <?= htmlspecialchars($post['author_name']) ?>
                                    </span>
                                    <span class="post-date">
                                        <i class="fas fa-calendar-alt"></i> <?= date('F j, Y', strtotime($post['created_at'])) ?>
                                    </span>
                                </div>
                                
                                <?php if (!empty($post['categories'])): ?>
                                    <div class="post-categories">
                                        <?php foreach (explode(', ', $post['categories']) as $category): ?>
                                            <a href="category.php?name=<?= urlencode($category) ?>" 
                                               class="category-badge">
                                                <?= htmlspecialchars($category) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($post['excerpt'])): ?>
                                    <div class="post-excerpt">
                                        <?= htmlspecialchars($post['excerpt']) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <a href="single-post.php?id=<?= $post['id'] ?>" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </main>

            <aside class="blog-sidebar">
                <section class="sidebar-widget">
                    <h3 class="widget-title">Categories</h3>
                    <ul class="category-list">
                        <?php foreach ($categories as $category): ?>
                            <li class="category-item">
                                <a href="category.php?id=<?= $category['id'] ?>" 
                                   class="category-link">
                                    <i class="fas fa-folder"></i> 
                                    <?= htmlspecialchars($category['name']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
                
                <section class="sidebar-widget">
                    <h3 class="widget-title">Subscribe</h3>
                    <form class="sidebar-newsletter">
                        <input type="email" placeholder="Your email address" required>
                        <button type="submit">Subscribe</button>
                    </form>
                </section>
            </aside>
        </div>
    </div>

    <?php include './admin/footer.php'; ?>
    
    <script src="js/main.js"></script>
</body>
</html>