<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../src/bdd/connexion.php';
$pdo = connecterBase();

// 1. Validation de l'identifiant reçu en GET
$idActivite = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idActivite || $idActivite <= 0) {
    $titrePage = 'Activité introuvable';
    require __DIR__ . '/../src/inclusions/entete.php';
    echo '<main class="container py-5"><div class="alert alert-danger">Identifiant d’activité invalide.</div><a href="activites.php" class="btn btn-secondary">Retour au catalogue</a></main>';
    require __DIR__ . '/../src/inclusions/pied.php';
    exit;
}

// 2. Récupération de l'activité, de sa catégorie et du nombre d'inscrits
$sql = "SELECT a.*, c.categorie,
        (SELECT COUNT(*) FROM inscription i WHERE i.ref_activite = a.id) AS nb_inscrits
        FROM activite a
        LEFT JOIN categorie c ON a.ref_categorie = c.id_categorie
        WHERE a.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $idActivite]);
$activite = $stmt->fetch();

if (!$activite) {
    $titrePage = 'Activité introuvable';
    require __DIR__ . '/../src/inclusions/entete.php';
    echo '<main class="container py-5"><div class="alert alert-warning">Aucune activité trouvée avec cet identifiant.</div><a href="activites.php" class="btn btn-secondary">Retour au catalogue</a></main>';
    require __DIR__ . '/../src/inclusions/pied.php';
    exit;
}

// 3. Calcul des places restantes
$placesRestantes = max(0, (int)$activite['capacite'] - (int)$activite['nb_inscrits']);
$estAnnulee = ($activite['etat'] ?? 'ouverte') === 'annulee';

$titrePage = $activite['titre'];
require __DIR__ . '/../src/inclusions/entete.php';
?>

    <main class="container py-5">
        <a href="activites.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Retour au catalogue</a>

        <div class="card">
            <div class="card-body">
                <div class="mb-2">
                    <span class="badge bg-primary"><?= htmlspecialchars($activite['categorie'] ?? 'Sans catégorie', ENT_QUOTES, 'UTF-8') ?></span>
                    <?php if ($estAnnulee): ?>
                        <span class="badge bg-danger">Annulée</span>
                    <?php endif; ?>
                </div>

                <h1 class="h3 mb-3"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="lead"><?= nl2br(htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8')) ?></p>

                <hr>

                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><strong>Date et heure :</strong> <?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></li>
                    <li class="mb-2"><strong>Lieu :</strong> <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?></li>
                    <li>
                        <strong>Places restantes :</strong>
                        <?php if ($placesRestantes > 0): ?>
                            <span class="text-success fw-bold"><?= $placesRestantes ?></span> / <?= (int)$activite['capacite'] ?>
                        <?php else: ?>
                            <span class="text-danger fw-bold">Complet (0 / <?= (int)$activite['capacite'] ?>)</span>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </main>

<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>