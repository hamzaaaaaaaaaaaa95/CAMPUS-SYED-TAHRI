<?php
$titrePage = 'Catalogue';
// Étape 1 : remplacer ce tableau de démonstration par les résultats d’une requête PDO.
require __DIR__ . '/../src/inclusions/entete.php';
require_once(__DIR__ . '/../src/bdd/connexion.php');
$pdo = connecterBase();
$retour = "../../public/activites.php";
$sql = 'SELECT id, titre, description, date_activite, lieu, capacite
        FROM activite
        ORDER BY date_activite ASC';
$requete = $pdo->query($sql);
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="container py-5">
    <h1>Catalogue des activités</h1>
    <form action="../src/traitement/traitementFiltre.php" method="get">
        <label>
            <select name="Filtre[Filtre]">
                <option value="Non">Pas de Filtre</option>
                <option value="NombrePlaceRestante">Filtre par nombre de place restante</option>
                <option value="Par catégorie">Filtre par Categorie</option>
            </select>
            <button type="submit">Filtre</button>
        </label>
    </form>
    <p class="text-secondary">Données de démonstration</p>
    <div class="catalogue row g-3">
        <?php foreach ($activites as $activite): ?>
            <article class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5"><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($activite['date_activite'])) ?></strong></p>
                        <p class="mb-0"><?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?> · <?= (int) $activite['capacite'] ?> places</p>
                        <a href="">S'Inscrire</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
