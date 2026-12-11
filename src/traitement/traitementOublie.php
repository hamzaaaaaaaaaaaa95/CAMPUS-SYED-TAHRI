<?php
require_once(__DIR__ . '/../bdd/connexion.php');
session_start();
$retour= "../../public/OublierMDP.php";
$pdo=connecterBase();
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "SELECT reponse_question FROM compte WHERE email = :email";
    $req = $pdo->prepare($sql);
    $req->execute(["email" => $_SESSION["Oemail"]]);
    $compte = $req->fetch(PDO::FETCH_ASSOC);
    if (!empty($compte) && password_verify($_POST['reponse'], $compte["reponse_question"])) {
        if ($_POST["CNmdp"] == $_POST["Nmdp"] && !empty($_POST["CNmdp"]) && !empty($_POST["Nmdp"])) {
            $mdp = password_hash($_POST["Nmdp"], PASSWORD_DEFAULT);
            $sql = "UPDATE compte SET mot_de_passe = :mdp WHERE email = :email";
            $req = $pdo->prepare($sql);
            $req->execute([
                'mdp' => $mdp,
                'email' => $_SESSION['Oemail']
            ]);
            header("Location: ../../public/FormulaireConnexion.php");
        } else {
            $_SESSION["Nmdp_erreur"] = "Mot de passe Ne correspond pas";
            header('Location:' . $retour, true, 302);
            exit;
        }
    } else {
        $_SESSION["Nmdp_erreur"] = "Mauvaise réponse à la question secrète";
        header('Location:' . $retour, true, 302);
        exit;
    }
}