<?php
session_start();
if(!empty($_SESSION['erreur_inscription'])) {
    $erreur = $_SESSION['erreur_inscription'];
    unset($_SESSION['erreur_inscription']);
}
require_once (__DIR__ . '/../src/bdd/connexion.php');
$pdo = connecterBase();
$sql="SELECT id_question, question FROM question ORDER BY id_question";
$questions = $pdo->query($sql);
$questions = $questions->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="assets/css/inscrire.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
<form action="../src/traitement/traitementInscription.php" method="post">
    <label for="nom">Votre nom : </label>
    <input type="text" name="nom" id="nom"><br>
    <label for="prenom">Votre prénom : </label>
    <input type="text" name="prenom" id="prenom"><br>
    <label for="email">Votre Adresse Electronique : </label>
    <input type="email" name="email" id="email"><br>
    <label for="mdp">Défenir votre mot de passe : </label>
    <input type="password" name="mdp" id="mdp"><br>
    <label for="Cmdp">Confirmer votre mot de passe :</label>
    <input type="password" name="Cmdp" id="Cmdp"><br>
    <label for="question">Question en cas d'oublie :</label>
    <select name="question[id_question]" id="question" required>
        <option value="">-- Choisir une question --</option>
        <?php foreach ($questions as $q) { ?>
            <option value="<?= $q['id_question'] ?>">
                <?= htmlspecialchars($q['question']) ?>
            </option>
        <?php } ?>
    </select><br>
    <label for="reponse">Votre réponse :</label>
    <input type="text" name="reponse" id="reponse" required><br>
    <?php
    if(isset($erreur)) { ?>
    <p class="erreur"> <?= htmlspecialchars($erreur); ?></p>
    <?php } ?>
    <button type="submit">S'inscrire</button>
</form>
</body>
</html>