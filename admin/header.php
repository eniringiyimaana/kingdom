<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Obwa Ikumbania Bwa Bugwere Royal Kingdom'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #013220; /* Dark green */
            --secondary-color: #d4af37; /* Gold */
            --accent-color: #8b0000; /* Dark red */
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --text-color: #333;
            --text-light: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
        
        header {
            background: linear-gradient(135deg, var(--primary-color), #025a30);
            color: var(--text-light);
            padding: 1.5rem 0;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 50%;
            border: 3px solid var(--secondary-color);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.5);
        }
        
        .header-text {
            text-align: center;
        }
        
        header h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .language-toggle {
            position: absolute;
            top: 1rem;
            right: 1rem;
        }
        
        .language-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .language-btn:hover {
            background: var(--secondary-color);
        }
        
        .admin-bar {
            background: var(--accent-color);
            color: white;
            padding: 0.5rem;
            text-align: center;
        }
        
        .admin-bar a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    
    
    <header>
        <div class="language-toggle">
            <button class="language-btn">English | Lugwere</button>
        </div>
        <div class="header-content">
            <div class="logo-container">
                <img src="img/logo.jpg" alt="Obwa Ikumbania Bwa Bugwere Royal Kingdom Logo" class="logo">
                <div class="header-text">
                    <h1>Obwa Ikumbania Bwa Bugwere Royal Kingdom</h1>
                    <p>A Trusted Hub for Culture, Heritage, and Community</p>
                </div>
            </div>
        </div>
    </header>