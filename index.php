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
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-dot"></span> Votre partenaire informatique</p>
            <h1>La technologie<br>au service de <span>vos idées.</span></h1>
            <p class="hero-description">Nous aidons les entreprises à travailler mieux grâce à des solutions informatiques fiables, claires et adaptées à leurs besoins.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="services.php">Découvrir nos services <span aria-hidden="true">→</span></a>
                <a class="text-link" href="entreprise.php">Qui sommes-nous ?</a>
            </div>
            <div class="hero-note"><span class="note-check">✓</span> Un accompagnement humain, à chaque étape.</div>
        </div>
        <div class="hero-art" aria-label="Illustration abstraite de solutions numériques">
            <div class="art-orbit orbit-one"></div>
            <div class="art-orbit orbit-two"></div>
            <div class="art-card">
                <div class="art-card-top"><span></span><span></span><span></span><b>VOTRE ACTIVITÉ</b></div>
                <div class="art-card-content">
                    <div class="art-label">Tout fonctionne.</div>
                    <div class="art-title">Vous avancez.</div>
                    <div class="art-chart"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                    <div class="art-status"><span></span> Systèmes opérationnels</div>
                </div>
            </div>
            <div class="floating-badge badge-blue"><span>✦</span> Simple &amp; fiable</div>
            <div class="floating-badge badge-orange"><span>+</span> À vos côtés</div>
        </div>
    </div>
</section>
<section class="intro section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Ce que nous faisons</p>
            <h2>Moins de complexité.<br><span>Plus de possibilités.</span></h2>
            <p>Nous mettons la technologie à votre portée pour que vous puissiez vous concentrer sur l'essentiel : votre métier.</p>
        </div>
        <div class="service-grid">
            <article class="service-card">
                <span class="service-icon icon-blue">01</span>
                <h3>Conseil &amp; accompagnement</h3>
                <p>Les bons choix informatiques, expliqués simplement et pensés pour votre entreprise.</p>
                <a href="services.php">En savoir plus <span aria-hidden="true">→</span></a>
            </article>
            <article class="service-card">
                <span class="service-icon icon-orange">02</span>
                <h3>Solutions numériques</h3>
                <p>Des outils et des services adaptés pour gagner du temps au quotidien.</p>
                <a href="services.php">En savoir plus <span aria-hidden="true">→</span></a>
            </article>
            <article class="service-card">
                <span class="service-icon icon-gray">03</span>
                <h3>Support &amp; maintenance</h3>
                <p>Une équipe disponible pour vous aider et garder vos équipements opérationnels.</p>
                <a href="services.php">En savoir plus <span aria-hidden="true">→</span></a>
            </article>
        </div>
    </div>
</section>
<section class="cta-band">
    <div class="container cta-inner">
        <div><p class="eyebrow eyebrow-light">Un projet en tête ?</p><h2>Parlons-en simplement.</h2></div>
        <a class="button button-white" href="contact.php">Nous contacter <span aria-hidden="true">→</span></a>
    </div>
</section>
<?php include 'inc/pied.php'; ?>