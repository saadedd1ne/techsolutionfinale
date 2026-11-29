<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?> | TechSolutions</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>
<?php include 'inc/menu.php'; ?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow"><span class="eyebrow-dot"></span> L'entreprise</p>
        <h1>La tech, c'est mieux<br>quand elle est <span>humaine.</span></h1>
        <p>TechSolutions est votre partenaire informatique de proximité. Notre mission : rendre la technologie utile, accessible et sereine pour votre entreprise.</p>
    </div>
</section>
<section class="section">
    <div class="container about-grid">
        <div class="about-highlight">
            <span class="highlight-symbol">T.</span>
            <p>« La bonne solution, c'est celle qui vous simplifie vraiment la vie. »</p>
            <span class="highlight-caption">Notre façon de voir les choses</span>
        </div>
        <div class="about-copy">
            <p class="eyebrow">Notre approche</p>
            <h2>À vos côtés, tout simplement.</h2>
            <p>Chaque entreprise est différente. C'est pourquoi nous prenons le temps de comprendre votre quotidien avant de vous proposer une solution.</p>
            <p>Pas de jargon inutile ni de solutions compliquées : nous privilégions l'écoute, la clarté et un accompagnement adapté à vos objectifs.</p>
            <ul class="check-list">
                <li><span>✓</span> Des conseils compréhensibles et transparents</li>
                <li><span>✓</span> Des solutions adaptées à votre réalité</li>
                <li><span>✓</span> Un interlocuteur disponible quand vous en avez besoin</li>
            </ul>
        </div>
    </div>
</section>
<section class="cta-band">
    <div class="container cta-inner">
        <div><p class="eyebrow eyebrow-light">Faisons connaissance</p><h2>Votre projet commence ici.</h2></div>
        <a class="button button-white" href="contact.php">Nous contacter <span aria-hidden="true">→</span></a>
    </div>
</section>
<?php include 'inc/pied.php'; ?>