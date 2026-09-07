<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akbar Aldyon Hidayat - Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/global.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="css/index.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="css/about.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="css/skills.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="css/projects.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="css/contact.css?v=<?= time(); ?>">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body>
    <!-- Preloader Loading Screen -->
    <div id="preloader">
        <div class="loader-content">
            <div class="loader-logo">
                Akbar<span>.dev</span>
            </div>
            <div class="typing-container">
                <span id="typing-text"></span><span class="cursor">|</span>
            </div>
            <div class="loader-bar">
                <div class="bar-fill"></div>
            </div>
        </div>
    </div>

    <!-- Full-Width Glassmorphism Navbar (TikTok Haekal Style) -->
    <header class="navbar">
        <div class="container nav-container">
            <a href="#home" class="logo">Akbar<span></span></a>
            
            <nav class="nav-menu" id="navMenu">
                <ul>
                    <li><a href="#home" class="nav-link active">Home</a></li>
                    <li><a href="#about" class="nav-link">About</a></li>
                    <li><a href="#skills" class="nav-link">Skills</a></li>
                    <li><a href="#projects" class="nav-link">Projects</a></li>
                    <li><a href="#contact" class="nav-link">Contact</a></li>
                </ul>
            </nav>

            <div class="nav-actions">
                <label class="theme-switch" for="themeToggle" aria-label="Toggle Light/Dark Mode">
                    <input type="checkbox" id="themeToggle">
                    <div class="slider">
                        <i class="fas fa-sun sun-icon"></i>
                        <i class="fas fa-moon moon-icon"></i>
                    </div>
                </label>
                <button class="nav-toggle" id="navToggle" aria-label="Toggle Navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <main class="main-content">