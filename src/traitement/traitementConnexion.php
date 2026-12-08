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
        $_SESSION['id'] = $compte["id_compte"];//1
        $_SESSION['nom'] = $compte["nom"];
        $_SESSION['prenom'] = $compte["prenom"];
        header('Location: ../../public/index.php',true,302);
        echo "Connexion réussie, bienvenue ".htmlspecialchars($compte["prenom"], ENT_QUOTES, "UTF-8")." !";
        exit;
    } else {
        echo "E-mail ou mot de passe incorrect";
    }
}