<?php

session_start();
require_once __DIR__ . '/../bdd/connexion.php';
$pdo = connecterBase();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_SESSION['connected'] === true) {
    $idActivite = (int) $_POST['id_activite'];
    $idCompte = (int) $_SESSION['id_compte'];

    $req = $pdo->prepare("SELECT * FROM activite WHERE id = :id");
    $req->execute(['id' => $idActivite]);
    $activite = $req->fetch(PDO::FETCH_ASSOC);

    $reqNb = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE ref_activite = :id");
    $reqNb->execute(['id' => $idActivite]);
    $nbInscrits = $reqNb->fetchColumn();

    $reqCheck = $pdo->prepare("SELECT * FROM inscription WHERE ref_activite = :id_act AND ref_compte = :id_compte");
    $reqCheck->execute(['id_act' => $idActivite, 'id_compte' => $idCompte]);

    if ($activite && $activite['etat'] != 'annulee' && strtotime($activite['date_activite']) > time() && $nbInscrits < $activite['capacite'] && !$reqCheck->fetch()) {
        $reqInsert = $pdo->prepare("INSERT INTO inscription (ref_activite, ref_compte, date_operation) VALUES (:id_act, :id_compte, CURDATE())");
        $reqInsert->execute(['id_act' => $idActivite, 'id_compte' => $idCompte]);
    }

    header("Location: ../../public/activite.php?id=$idActivite");
    exit();
}
