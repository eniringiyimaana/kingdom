<nav>
    <div class="nav-container">
        <a href="index.html">Home</a>
        <a href="history.html">Our History</a>
        <a href="blog.php">Blog</a>
        <a href="events.html">Events</a>
        <a href="gallery.html">Gallery</a>
        <a href="leadership.html">Royal Council</a>
        <a href="contact.html">Contact</a>
       
    </div>
</nav>

<style>
    nav {
        background-color: var(--dark-color);
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    }
    
    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    nav a {
        color: var(--text-light);
        padding: 1rem 1.5rem;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
    }
    
    nav a:hover {
        background-color: rgba(255,255,255,0.1);
        color: var(--secondary-color);
    }
    
    nav a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 3px;
        background: var(--secondary-color);
        transition: width 0.3s ease;
    }
    
    nav a:hover::after {
        width: 70%;
    }
    
    @media (max-width: 768px) {
        .nav-container {
            flex-direction: column;
            align-items: center;
        }
        
        nav a {
            padding: 0.8rem;
            width: 100%;
            text-align: center;
        }
    }
</style>