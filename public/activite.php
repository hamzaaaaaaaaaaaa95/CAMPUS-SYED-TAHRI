<?php
session_start();
if ($_SESSION['connected'] === true) {
    require_once __DIR__ . '/../src/bdd/connexion.php';
    $pdo = connecterBase();

    $id = (int) $_GET['id'];

    $req = $pdo->prepare("SELECT * FROM activite WHERE id = :id");
    $req->execute(['id' => $id]);
    $activite = $req->fetch(PDO::FETCH_ASSOC);

    $reqNb = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE ref_activite = :id");
    $reqNb->execute(['id' => $id]);
    $nbInscrits = $reqNb->fetchColumn();

    $placesRestantes = $activite['capacite'] - $nbInscrits;

    $titrePage = 'Activité';
    require __DIR__ . '/../src/inclusions/entete.php';
    ?>
    <main class="container py-5">
        <a href="activites.php">Retour</a>
        <h1><?= htmlspecialchars($activite['titre']) ?></h1>
        <p><?= htmlspecialchars($activite['description']) ?></p>
        <p>Date : <?= $activite['date_activite'] ?></p>
        <p>Lieu : <?= htmlspecialchars($activite['lieu']) ?></p>
        <p>Places restantes : <?= $placesRestantes ?> / <?= $activite['capacite'] ?></p>

        <?php if ($placesRestantes > 0 && $activite['etat'] != 'annulee' && strtotime($activite['date_activite']) > time()): ?>
            <form action="../src/traitement/traitementParticipation.php" method="post">
                <input type="hidden" name="id_activite" value="<?= $activite['id'] ?>">
                <button type="submit">Confirmer l'inscription</button>
            </form>
        <?php else: ?>
            <p>Inscription impossible (activité complète, passée ou annulée).</p>
        <?php endif; ?>
    </main>
    <?php
    require __DIR__ . '/../src/inclusions/pied.php';
} else {
    header('Location: FormulaireConnexion.php', true, 302);
}