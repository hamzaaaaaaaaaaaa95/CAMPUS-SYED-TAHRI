

<?php
session_start();
require_once(__DIR__ . '/../src/bdd/connexion.php');
$pdo = connecterBase();
if(!empty($_SESSION['Nmdp_erreur'])) {
    $erreur = $_SESSION['Nmdp_erreur'];
    unset($_SESSION['Nmdp_erreur']);
}
$sql = "SELECT question.question
        FROM compte
        INNER JOIN question ON compte.ref_question = question.id_question 
        WHERE compte.email = :email";//
$requete = $pdo->prepare($sql);
$requete->execute([':email' => $_SESSION['Oemail']]);
$requete = $requete->fetch(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="assets/css/inscrire.css">

<form action="../src/traitement/traitementOublie.php" method="post">
    <label for="reponse"><?= htmlspecialchars($requete['question']) ?></label>
    <input type="text" name="reponse" id="reponse">
    <label for="1">Nouveau mdp :</label>
    <input type="password" name="Nmdp" id="1">
    <label for="2">Confirmation</label>
    <input type="password" name="CNmdp" id="2">
    <?php
    if(isset($erreur)) { ?>
        <p class="erreur"> <?= htmlspecialchars($erreur); ?></p>
    <?php } ?>
    <button type="submit">Changer</button>
</form>
