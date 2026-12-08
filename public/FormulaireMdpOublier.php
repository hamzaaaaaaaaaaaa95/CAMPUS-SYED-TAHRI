<?php
require_once(__DIR__ . '/../src/bdd/connexion.php');
$pdo = connecterBase();
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['email'])) {
        $sql = "SELECT email FROM compte WHERE email = :email";
        $requete = $pdo->prepare($sql);
        $requete->execute([':email' => $_POST['email']]);
        $compte = $requete->fetch(PDO::FETCH_ASSOC);
        if (empty($compte)) {
            echo "Le compte n'existe pas, Veuillez ressaye !";
        } else {
            header('Location:OublierMDP.php', true, 302);
        }
    }
}
?>
<form method="post">
    <label for="email">Email </label>
    <input type="email" name="email" id="email">
    <button type="submit">Changer le mot de passe</button>
</form>
