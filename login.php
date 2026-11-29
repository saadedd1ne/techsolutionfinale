<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Connectez-vous à votre espace salarié TechSolutions.">
    <title>Connexion | TechSolutions</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body class="login-body">
<?php include 'inc/menu.php'; ?>
<main class="login-page">
    <h1>Connexion</h1>
    <p class="login-description">Connectez-vous avec votre identifiant</p>

    <section class="login-card" aria-label="Formulaire de connexion">
        <form class="login-form" method="post" action="verifier.php">
            <div class="login-field">
                <label for="identifiant">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" autocomplete="username" required>
            </div>
            <div class="login-field">
                <label for="motdepasse">Mot de passe</label>
                <input type="password" id="motdepasse" name="motdepasse" autocomplete="current-password" required>
            </div>
            <button class="login-submit" type="submit">Se connecter</button>
        </form>
    </section>
</main>
</body>
</html>