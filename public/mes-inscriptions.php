<?php
session_start();
if ($_SESSION['connected'] === true) {
    require_once __DIR__ . '/../src/bdd/connexion.php';
    $pdo = connecterBase();

    $idCompte = (int) $_SESSION['id_compte'];

    $sql = "SELECT activite.*, inscription.date_operation 
            FROM inscription 
            INNER JOIN activite ON inscription.ref_activite = activite.id 
            WHERE inscription.ref_compte = :id_compte 
            ORDER BY activite.date_activite ASC";
    $req = $pdo->prepare($sql);
    $req->execute(['id_compte' => $idCompte]);
    $inscriptions = $req->fetchAll(PDO::FETCH_ASSOC);

    $titrePage = 'Mes inscriptions';
    require __DIR__ . '/../src/inclusions/entete.php';
    ?>
    <main class="container py-5">
        <h1>Mes inscriptions</h1>
        <a href="activites.php">Retour au catalogue</a>

        <?php if (empty($inscriptions)): ?>
            <p>Vous n'êtes inscrit à aucune activité.</p>
        <?php else: ?>
            <?php foreach ($inscriptions as $act): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h2><?= htmlspecialchars($act['titre']) ?></h2>
                        <p>Date : <?= $act['date_activite'] ?> | Lieu : <?= htmlspecialchars($act['lieu']) ?></p>

                        <?php if ($act['etat'] == 'annulee'): ?>
                            <p class="text-danger"><strong>Activité annulée</strong></p>
                        <?php elseif (strtotime($act['date_activite']) > time()): ?>
                            <form action="../src/traitement/traitementDesistement.php" method="post">
                                <input type="hidden" name="id_activite" value="<?= $act['id'] ?>">
                                <button type="submit">Se désister</button>
                            </form>
                        <?php else: ?>
                            <p>Activité passée</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
    <?php
    require __DIR__ . '/../src/inclusions/pied.php';
} else {
    header('Location: FormulaireConnexion.php', true, 302);
}