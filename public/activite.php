<?php
session_start();
if (($_SESSION['connected'] ?? false) === true) {
    require_once __DIR__ . '/../src/bdd/connexion.php';
    $pdo = connecterBase();

    $id = (int) ($_GET['id'] ?? 0);

    $req = $pdo->prepare("SELECT * FROM activite WHERE id = :id");
    $req->execute(['id' => $id]);
    $activite = $req->fetch(PDO::FETCH_ASSOC);

    // Si l'activité n'existe pas, retour au catalogue
    if (!$activite) {
        header('Location: activites.php');
        exit;
    }

    $reqNb = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE ref_activite = :id");
    $reqNb->execute(['id' => $id]);
    $nbInscrits = (int) $reqNb->fetchColumn();

    $placesRestantes = $activite['capacite'] - $nbInscrits;

    // Fonctionne même si la colonne "etat" n'existe pas
    $annulee = (($activite['etat'] ?? '') === 'annulee');
    $passee = strtotime($activite['date_activite']) <= time();

    $titrePage = 'Activité';
    require __DIR__ . '/../src/inclusions/entete.php';
    ?>
    <main class="container py-5">
        <a href="activites.php">Retour</a>
        <h1><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Date : <?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></p>
        <p>Lieu : <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Places restantes : <?= $placesRestantes ?> / <?= (int) $activite['capacite'] ?></p>

        <?php if ($placesRestantes > 0 && !$annulee && !$passee) { ?>
            <form action="../src/traitement/traitementParticipation.php" method="post">
                <input type="hidden" name="id_activite" value="<?= (int) $activite['id'] ?>">
                <button type="submit">Confirmer l'inscription</button>
            </form>
        <?php } else { ?>
            <p>Inscription impossible (activité complète, passée ou annulée).</p>
        <?php } ?>
    </main>
    <?php
    require __DIR__ . '/../src/inclusions/pied.php';
} else {
    header('Location: FormulaireConnexion.php', true, 302);
}