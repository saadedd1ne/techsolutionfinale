
<?php
$page_title = 'Nos services';
$page_description = 'Découvrez nos formules de maintenance, de sauvegarde et d’assistance informatique.';
include 'inc/infos.php';
?>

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
        <p class="eyebrow"><span class="eyebrow-dot"></span> Nos services</p>
        <h1>Tout ce qu'il faut.<br><span>Rien de superflu.</span></h1>
        <p>Des services informatiques pratiques et adaptés pour vous accompagner à chaque étape.</p>
    </div>
</section>
<section class="pricing-section" aria-labelledby="pricing-title">
    <div class="container">
        <div class="pricing-heading">
            <p class="eyebrow">Des tarifs clairs</p>
            <h2 id="pricing-title">Choisissez votre formule</h2>
            <p>Un accompagnement adapté à vos besoins, sans mauvaise surprise.</p>
        </div>
        <div class="pricing-table-wrap">
            <table class="pricing-table">
                <thead>
                    <tr>
                        <th scope="col">Formule</th>
                        <th scope="col">Ce qui est compris</th>
                        <th scope="col">Tarif H.T.</th>
                        <th scope="col">Tarif T.T.C.</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row"><span class="plan-name">Essentiel</span><span class="plan-frequency">À l'heure</span></th>
                        <td>Intervention à la demande</td>
                        <td class="price-cell"><?= number_format(60, 2, ',', ' ') ?> €</td>
                        <td class="price-cell price-including-tax"><?= number_format(60 * (1 + $tva / 100), 2, ',', ' ') ?> €</td>
                    </tr>
                    <tr>
                        <th scope="row"><span class="plan-name">Sérénité</span><span class="plan-frequency">Par mois</span></th>
                        <td>Maintenance et sauvegarde</td>
                        <td class="price-cell"><?= number_format($serenite, 2, ',', ' ') ?> €</td>
                        <td class="price-cell price-including-tax"><?= number_format($serenite * (1 + $tva / 100), 2, ',', ' ') ?> €</td>
                    </tr>
                    <tr class="plan-featured">
                        <th scope="row"><span class="plan-name">Premium</span><span class="plan-frequency">Par mois</span></th>
                        <td>Tout compris, assistance illimitée</td>
                        <td class="price-cell"><?= number_format($premium, 2, ',', ' ') ?> €</td>
                        <td class="price-cell price-including-tax"><?= number_format($premium * (1 + $tva / 100), 2, ',', ' ') ?> €</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="pricing-tax-note">Tous les prix sont indiqués en euros. TVA : <?= number_format($tva, 0, ',', ' ') ?> %.</p>
    </div>
</section>
<section class="section services-section">
    <div class="container">
        <div class="service-list">
            <article class="service-detail">
                <span class="service-icon icon-blue">01</span>
                <div><p class="eyebrow">Bien démarrer</p><h2>Conseil &amp; accompagnement</h2><p>Nous vous aidons à choisir les outils et les solutions qui correspondent vraiment à votre activité, votre équipe et votre budget.</p></div>
            </article>
            <article class="service-detail">
                <span class="service-icon icon-orange">02</span>
                <div><p class="eyebrow">Mieux travailler</p><h2>Solutions numériques</h2><p>Nous mettons en place des outils numériques utiles et faciles à prendre en main pour simplifier vos processus quotidiens.</p></div>
            </article>
            <article class="service-detail">
                <span class="service-icon icon-gray">03</span>
                <div><p class="eyebrow">Rester serein</p><h2>Support &amp; maintenance</h2><p>En cas de question ou de souci technique, nous sommes là pour vous assister et vous aider à garder le cap.</p></div>
            </article>
        </div>
        <div class="services-note"><span>?</span><p>Vous ne savez pas par où commencer ? <a href="contact.php">Parlons de vos besoins.</a></p></div>
    </div>
</section>
<section class="cta-band">
    <div class="container cta-inner">
        <div><p class="eyebrow eyebrow-light">Un besoin spécifique ?</p><h2>On trouvera la bonne approche.</h2></div>
        <a class="button button-white" href="contact.php">Parlons de votre projet <span aria-hidden="true">→</span></a>
    </div>
</section>
<?php include 'inc/pied.php'; ?>