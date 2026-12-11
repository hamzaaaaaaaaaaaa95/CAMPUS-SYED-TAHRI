<?php
require_once(__DIR__ . '/../bdd/connexion.php');
$pdo = connecterBase();
$retour = "../../public/FormulaireInscription.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['email'])) {
        $sql = "SELECT email FROM compte WHERE email = :email";
        $requete = $pdo->prepare($sql);
        $requete->execute([':email' => $_POST['email']]);
        $compte = $requete->fetch(PDO::FETCH_ASSOC);
        if (!empty($compte)) {
            $existanceDuCompte = true;
            session_start();
            $_SESSION['erreur_inscription'] = "Le compte existe déjà, Veuillez vous connecter !";
            header('Location:' . $retour, true, 302);
            exit;
        } else {
            $existanceDuCompte = false;
        }

    }
    if ($_POST['nom'] === '' || $_POST['prenom'] === '' || $_POST['mdp'] === '' || $_POST['Cmdp'] === '') {
        session_start();
        $_SESSION['erreur_inscription'] = "Veuillez remplir tous les champs !";
        header('Location:' . $retour, true, 302);
        exit;
    }
    if (!empty($_POST['email'])) {
        if(!empty($_POST['mdp']) && $existanceDuCompte === false){
            if (empty($_POST['question']) || empty($_POST['reponse'])) {
                session_start();
                $_SESSION['erreur_inscription'] = "Choisissez une question et donnez une réponse.";
                header('Location:' . $retour, true, 302);
                exit;
            }
            if ($_POST['mdp'] === $_POST['Cmdp']) {
                $email = trim($_POST["email"]);
                $nom = trim($_POST["nom"]);
                $prenom = trim($_POST["prenom"]);
                $mdp = trim($_POST["mdp"]);
                $ref = $_POST["question"]["id_question"];
                $reponse = password_hash($_POST["reponse"], PASSWORD_DEFAULT);
                $hash = password_hash($mdp, PASSWORD_DEFAULT);
                $sql = "INSERT INTO compte (nom, prenom, email, mot_de_passe,ref_question,reponse_question) VALUES (:nom, :prenom, :email, :mot_de_passe, :ref, :reponse)";
                $requete = $pdo->prepare($sql);
                $requete->execute([
                    "email" => $email,
                    "nom" => $nom,
                    "prenom" => $prenom,
                    "mot_de_passe" => $hash,
                    "ref"=> $ref,
                    "reponse" => $reponse]);
                header('Location: ../../public/FormulaireConnexion.php', true, 302);
                exit();
            } else {
                session_start();
                $_SESSION['erreur_inscription'] = "Les mots de passe ne correspondent pas, veuillez reesseyer";
                header('Location:' . $retour, true, 302);
                exit;
            }
        }
    }else{
        session_start();
        $_SESSION['erreur_inscription'] = "Il manque votre adresse email !";
        header('Location:' . $retour, true, 302);
        exit;
    }
}