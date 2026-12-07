<?php
session_start();
require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

$reqCat = $pdo->query("SELECT id_categorie, categorie FROM categorie ORDER BY categorie ASC");
$categories = $reqCat->fetchAll();

$idCategorie = 0;
if (isset($_GET['categorie']) && $_GET['categorie'] != '') {
    $idCategorie = (int) $_GET['categorie'];
}

if ($idCategorie > 0) {
    $sql = "SELECT activite.*, categorie.categorie 
            FROM activite 
            LEFT JOIN categorie ON activite.ref_categorie = categorie.id_categorie
            WHERE activite.date_activite > NOW() AND activite.ref_categorie = :id_cat
            ORDER BY activite.date_activite ASC";
    $req = $pdo->prepare($sql);
    $req->execute(['id_cat' => $idCategorie]);
} else {
    $sql = "SELECT activite.*, categorie.categorie 
            FROM activite 
            LEFT JOIN categorie ON activite.ref_categorie = categorie.id_categorie
            WHERE activite.date_activite > NOW()
            ORDER BY activite.date_activite ASC";
    $req = $pdo->query($sql);
}
$activites = $req->fetchAll();

$titrePage = 'Catalogue';
require __DIR__ . '/../src/inclusions/entete.php';
?>
    <main class="container py-5">
        <h1>Catalogue des activités</h1>

        <form method="get" action="activites.php" class="row g-2 mb-4">
            <div class="col-auto">
                <select name="categorie" class="form-select">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id_categorie'] ?>" <?php if ($idCategorie == $cat['id_categorie']) echo 'selected'; ?>>
                            <?= htmlspecialchars($cat['categorie'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filtrer</button>
            </div>
        </form>

        <?php if (empty($activites)): ?>
            <p>Aucune activité à venir pour le moment.</p>
        <?php else: ?>
            <div class="catalogue row g-3">
                <?php foreach ($activites as $activite): ?>
                    <article class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <span class="badge bg-secondary mb-2"><?= htmlspecialchars($activite['categorie'], ENT_QUOTES, 'UTF-8') ?></span>
                                <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                                <p class="mb-2"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                                <a href="activite.php?id=<?= (int) $activite['id'] ?>" class="btn btn-sm btn-outline-primary">Voir la fiche</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>