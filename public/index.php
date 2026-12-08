<?php
$titrePage = 'Accueil';
require __DIR__ . '/../src/inclusions/entete.php';
?>
<header>
    <?php if(isset($_SESSION["id"])){ ?>
        <a href="deconnexion.php">Deconnecter</a>
    <?php }else {?>
        <a href="FormulaireConnexion.php">Connexion</a>
    <?php }
    if(isset($_SESSION["id"])) {
        session_start();
        echo "Bonjour" . $_SESSION["nom"] . " " . $_SESSION["prenom"] . "et bienvenue";
    }
    ?>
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
