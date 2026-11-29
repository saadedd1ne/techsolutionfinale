<?php
session_start();

// Page réservée aux personnes connectées...
if (!isset($_SESSION["id"])) {
    header("Location: connexion.php");
    exit;
}
// ... et, parmi elles, à l'administrateur
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: espace.php");
    exit;
}


require "inc/infos.php";
require "inc/bdd.php";

$requete = $pdo->query(
    "SELECT id, identifiant, prenom, nom, service, role
     FROM utilisateurs
     ORDER BY nom, prenom"
);
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des utilisateurs | TechSolutions</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>
<?php include "inc/menu.php"; ?>
<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow"><span class="eyebrow-dot"></span> Administration</p>
            <h1>Gestion des utilisateurs</h1>
            <p>Consultez les comptes salariés enregistrés.</p>
        </div>
    </section>
    <section class="section">
        <div class="container pricing-table-wrap">
            <table class="pricing-table">
                <thead>
                    <tr>
                        <th>Identifiant</th>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Service</th>
                        <th>Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $utilisateur) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($utilisateur["identifiant"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur["prenom"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur["nom"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur["service"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur["role"], ENT_QUOTES, "UTF-8"); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include "inc/pied.php"; ?>
</body>
</html>