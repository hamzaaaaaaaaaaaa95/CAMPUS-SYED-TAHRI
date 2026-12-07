<?php
require_once(__DIR__ . '/../bdd/connexion.php');
$pdo = connecterBase();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["login"]);
    $mdp = $_POST["mdp"];

    $sql = "SELECT id_compte, prenom, mot_de_passe FROM compte WHERE email = :User_mail";
    $requete = $pdo->prepare($sql);
    $requete->execute(["User_mail" => $email]);
    $compte = $requete->fetch(PDO::FETCH_ASSOC);
    if(!empty($compte) && password_verify($mdp, $compte["mot_de_passe"])){
        session_start();
        echo "Connexion réussie, bienvenue ".htmlspecialchars($compte["prenom"], ENT_QUOTES, "UTF-8")." !";
    } else {
        echo "E-mail ou mot de passe incorrect";
    }
}