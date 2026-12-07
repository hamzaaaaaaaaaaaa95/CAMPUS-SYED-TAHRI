<?php
require_once(__DIR__ . '/../bdd/connexion.php');
$pdo = connecterBase();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['mdp'] === $_POST['Cmdp']) {
        $email = trim($_POST["email"]);
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $mdp = trim($_POST["mdp"]);
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :mot_de_passe)";
        $requete = $pdo->prepare($sql);
        $requete->execute([
            "email" => $email,
            "nom" => $nom,
            "prenom" => $prenom,
            "mot_de_passe" => $hash]);
        echo "Inscription réussie !";
        header('Location: ../../public/FormulaireConnexion.html',true,302);
        exit();
    } else {
        echo "Les mots de passe ne correspondent pas, veuillez reesseyer";
    }
}