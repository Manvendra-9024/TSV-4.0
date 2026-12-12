<?php
require_once __DIR__ . '/functions.php';

$languageUrl = strtok($_SERVER['REQUEST_URI'], '?');
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($currentLanguage) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#080808">

    <title>The Sixth Vision | Technology & Digital Growth</title>

    <meta name="description"
          content="Software development, AI automation, digital marketing, analytics and cybersecurity solutions for businesses in India and worldwide.">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="site-header" id="siteHeader">
    <div class="container nav-wrapper">

        <a href="index.php" class="brand">
            <img src="assets/images/logo.png"
                 alt="The Sixth Vision"
                 class="brand-logo">
        </a>

        <button class="menu-toggle"
                id="menuToggle"
                aria-label="Toggle navigation"
                aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="index.php"><?= t('home') ?></a>
            <a href="about.php"><?= t('about') ?></a>
            <a href="services.php"><?= t('services') ?></a>
            <a href="industries.php"><?= t('industries') ?></a>
            <a href="portfolio.php"><?= t('portfolio') ?></a>
            <a href="insights.php"><?= t('insights') ?></a>

            <div class="language-switcher">
                <a href="<?= htmlspecialchars($languageUrl) ?>?lang=en">EN</a>
                <span>|</span>
                <a href="<?= htmlspecialchars($languageUrl) ?>?lang=hi">हिंदी</a>
            </div>

            <a href="contact.php" class="btn btn-gold nav-cta">
                <?= t('lets_talk') ?> →
            </a>
        </nav>

    </div>
</header>