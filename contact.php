<?php
include 'inc/infos.php'; ?>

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
        <p class="eyebrow"><span class="eyebrow-dot"></span> Contact</p>
        <h1>Un projet, une question ?<br><span>On vous écoute.</span></h1>
        <p>Expliquez-nous simplement ce dont vous avez besoin. Nous serons ravis d'échanger avec vous.</p>
    </div>
</section>
<section class="section contact-section">
    <div class="container contact-grid">
        <div class="contact-copy">
            <p class="eyebrow">Restons en contact</p>
            <h2>Un premier échange, sans pression.</h2>
            <p>Besoin d'un conseil, d'un accompagnement ou simplement envie d'en savoir plus ? Contactez-nous par e-mail ou par téléphone.</p>
            <div class="contact-method">
                <span class="contact-icon">✉</span>
                <div><span class="contact-label">E-mail</span><a href="mailto:contact@techsolutions.fr">contact@techsolutions.fr</a></div>
            </div>
            <div class="contact-method">
                <span class="contact-icon contact-icon-orange">☎</span>
                <div><span class="contact-label"><p><strong>Téléphone :</strong> <?php echo $telephone; ?></p><p><strong>Adresse :</strong> <?php echo $adresse; ?></p></div>
            </div>
        </div>
        <div class="contact-card">
            <span class="contact-card-mark">T.</span>
            <h3>À bientôt !</h3>
            <p>Nous prendrons le temps de comprendre votre besoin et de vous répondre avec une proposition claire.</p>
            <a class="button button-primary" href="mailto:contact@techsolutions.fr?subject=Mon%20projet%20TechSolutions">Écrire un e-mail <span aria-hidden="true">→</span></a>
            <p class="contact-small">Une réponse personnalisée, tout simplement.</p>
        </div>
    </div>
</section>
<?php include 'inc/pied.php'; ?>