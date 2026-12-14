<?php
session_start();
$connected = $_SESSION['connected'];
if($connected === true){
    $titrePage = 'Catalogue';
    $activites="";
// Étape 1 : remplacer ce tableau de démonstration par les résultats d’une requête PDO.
    require __DIR__ . '/../src/inclusions/entete.php';
    require_once(__DIR__ . '/../src/bdd/connexion.php');
    $pdo = connecterBase();
    $sql = 'SELECT id, titre, description, date_activite, lieu, capacite
        FROM activite
        ORDER BY date_activite ASC';
    $requete = $pdo->query($sql);
    $activites = $requete->fetchAll(PDO::FETCH_ASSOC);
    $retour = "../../public/activites.php";


    ?>
    <main class="container py-5">
        <h1>Catalogue des activités</h1>
        <?php
        if($_SERVER["REQUEST_METHOD"] === "GET") {
            if (($_GET['filtre']['filtre'] ?? null) == "non") {
                $sql = 'SELECT id, titre, description, date_activite, lieu, capacite
        FROM activite
        ORDER BY date_activite ASC';
                $requete = $pdo->query($sql);
                $activites = $requete->fetchAll(PDO::FETCH_ASSOC);
            } elseif (($_GET['filtre']['filtre'] ?? null) === "places") {
                $sql = 'SELECT id, titre, description, date_activite, lieu, capacite
        FROM activite
        WHERE capacite > 0
        ORDER BY capacite DESC';
                $requete = $pdo->query($sql);
                $activites = $requete->fetchAll(PDO::FETCH_ASSOC);

            }elseif (($_GET['filtre']['filtre'] ?? null) === "lieu") {
                ?>
                <form>
                    <input type="hidden" name="filtre[filtre]" value="lieu">
                    <label for="lieu">Lieu</label>
                    <input type="text" name="Endroit" id="lieu">
                    <button type="submit">Filtre</button>
                </form>

                <?php
                if(!empty($_GET['Endroit'])) {
                    $sql = 'SELECT id, titre, description, date_activite, lieu, capacite
        FROM activite
        WHERE lieu LIKE :lieu
        ORDER BY lieu ASC';
                    $requete = $pdo->prepare($sql);
                    $requete->execute(["lieu"=>"%".$_GET['Endroit']."%"]);
                    $activites = $requete->fetchAll(PDO::FETCH_ASSOC);
                }
            }elseif (($_GET['filtre']['filtre'] ?? null) === "categorie") {
                ?>
                <ul>
                    <li>Jeux</li>
                    <li>Sport</li>
                    <li>Info</li>
                    <li>Rencontre</li>
                </ul>
                <form method="get">
                    <input type="hidden" name="filtre[filtre]" value="categorie">
                    <label for ="c">Categorie</label>
                    <input type="text" name="categori" id="c">
                    <button type="submit">Filtre</button>
                </form>
                <?php
                if (!empty($_GET['categori'])) {
                    $sql = 'SELECT id_categorie, categorie FROM categorie
                    WHERE categorie LIKE :categorie';
                    $requete = $pdo->prepare($sql);
                    $requete->execute(["categorie" => "%".$_GET['categori']."%"]);
                    $valeur = $requete->fetch(PDO::FETCH_ASSOC);

                    if (!empty($valeur)) {
                        $sql = 'SELECT id, titre, description, date_activite, lieu, capacite
            FROM activite
            WHERE ref_categorie = :categorie';
                        $requete = $pdo->prepare($sql);
                        $requete->execute(["categorie" => $valeur["id_categorie"]]);
                        $activites = $requete->fetchAll(PDO::FETCH_ASSOC);
                    }
                }
            }
        }
        ?>

        <form method="get">
            <label>
                <select name="filtre[filtre]">
                    <option value="non">Sans filtre</option>
                    <option value="places">Par places</option>
                    <option value="categorie">Par catégorie</option>
                    <option value="lieu">Par lieu</option>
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
                            <a href="activite.php?id=<?= (int) $activite['id'] ?>" class="btn btn-primary btn-sm mt-2">S'inscrire</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
    <?php require __DIR__ . '/../src/inclusions/pied.php';
}else{
    header('Location: FormulaireConnexion.php',true,302);
} ?>
