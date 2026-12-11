<?php
require_once __DIR__ . '/data.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Portfolio Dorian JACQUES | BTS SIO SISR';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body>
    <header class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">Portfolio <span>Dorian JACQUES</span></a>

            <nav class="nav-links" id="navLinks">
                <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Accueil</a>
                <a href="profil.php" class="<?= $currentPage === 'profil.php' ? 'active' : '' ?>">Profil & CV</a>
                <a href="ecole.php" class="<?= $currentPage === 'ecole.php' ? 'active' : '' ?>">École</a>
                <a href="experiences.php" class="<?= $currentPage === 'experiences.php' ? 'active' : '' ?>">Expériences</a>
                <a href="competences.php" class="<?= $currentPage === 'competences.php' ? 'active' : '' ?>">Compétences</a>
                <a href="tp.php" class="<?= $currentPage === 'tp.php' ? 'active' : '' ?>">TP</a>
                <a href="contact.php" class="btn-nav <?= $currentPage === 'contact.php' ? 'active-btn' : '' ?>">Contact</a>
            </nav>

            <div class="nav-actions">
                <button id="themeToggle" class="icon-btn" aria-label="Changer le thème" title="Mode sombre / clair">🌓</button>
                <button id="menuToggle" class="icon-btn mobile-only" aria-label="Menu">☰</button>
            </div>
        </div>
    </header>
    <main class="main-content">