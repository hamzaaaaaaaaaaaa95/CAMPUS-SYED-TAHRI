<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

// 1. Récupérer toutes les catégories pour le filtre
$stmtCat = $pdo->query("SELECT id_categorie, categorie FROM categorie ORDER BY categorie ASC");
$categories = $stmtCat->fetchAll();

// 2. Récupérer et valider le filtre catégorie depuis l'URL (?categorie=...)
$idCategorie = filter_input(INPUT_GET, 'categorie', FILTER_VALIDATE_INT);

// 3. Construire la requête des activités à venir
$sql = "SELECT a.*, c.categorie,
        (SELECT COUNT(*) FROM inscription i WHERE i.ref_activite = a.id) AS nb_inscrits
        FROM activite a
        LEFT JOIN categorie c ON a.ref_categorie = c.id_categorie
        WHERE a.date_activite > NOW()";

$params = [];
if ($idCategorie && $idCategorie > 0) {
    $sql .= " AND a.ref_categorie = :id_categorie";
    $params['id_categorie'] = $idCategorie;
}

$sql .= " ORDER BY a.date_activite ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$activites = $stmt->fetchAll();

$titrePage = 'Catalogue';
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <h1 class="mb-0">Catalogue des activités</h1>

            <!-- Formulaire de filtre par catégorie -->
            <form method="get" action="activites.php" class="d-flex gap-2 align-items-center">
                <label for="categorie" class="form-label mb-0 text-nowrap">Catégorie :</label>
                <select name="categorie" id="categorie" class="form-select" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id_categorie'] ?>" <?= ($idCategorie === (int)$cat['id_categorie']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['categorie'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($idCategorie): ?>
                    <a href="activites.php" class="btn btn-outline-secondary">Réinitialiser</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($activites)): ?>
            <div class="alert alert-info">Aucune activité à venir ne correspond à votre recherche.</div>
        <?php else: ?>
            <div class="catalogue row g-3">
                <?php foreach ($activites as $activite): ?>
                    <?php $placesRestantes = max(0, (int)$activite['capacite'] - (int)$activite['nb_inscrits']); ?>
                    <article class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-primary"><?= htmlspecialchars($activite['categorie'] ?? 'Sans catégorie', ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php if (($activite['etat'] ?? 'ouverte') === 'annulee'): ?>
                                        <span class="badge bg-danger">Annulée</span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="flex-grow-1"><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>

                                <p class="mb-1"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                                <p class="mb-3 text-muted"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= $placesRestantes ?> place(s) restante(s)</p>

                                <a href="activite.php?id=<?= (int)$activite['id'] ?>" class="btn btn-outline-primary mt-auto">Voir la fiche</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>