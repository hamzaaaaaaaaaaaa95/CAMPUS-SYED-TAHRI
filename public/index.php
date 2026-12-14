<?php
$titrePage = 'Accueil';
require __DIR__ . '/../src/inclusions/entete.php';
session_start();
?>
<header class="d-flex justify-content-between align-items-center px-4 py-3 bg-white shadow-sm">
    <?php if(isset($_SESSION["id"])){ ?>
        <a href="deconnexion.php" class="btn btn-primary">Deconnecter</a>
    <?php }else {?>
        <a href="FormulaireConnexion.php" class="btn btn-primary">Connexion</a>
    <?php }
    if(isset($_SESSION["id"])) {
        echo "Bonjour" . $_SESSION["nom"] . " " . $_SESSION["prenom"];
    }
    ?>
    <a href="mes-inscriptions.php">Mes inscriptions</a>
</header>
<main class="container py-5">
    <section class="hero">
        <p class="eyebrow">VIE DU CAMPUS</p>
        <h1>Les activités du campus</h1>
        <p class="lead">Découvrez les ateliers, les rencontres et les événements proposés aux étudiants.</p>
        <a class="btn btn-primary" href="activites.php">Consulter le catalogue</a>
    </section>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
