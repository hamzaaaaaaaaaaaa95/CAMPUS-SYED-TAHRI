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

    if ($activite && $activite['etat'] != 'annulee' && strtotime($activite['date_activite']) > time()) {
        $reqDel = $pdo->prepare("DELETE FROM inscription WHERE ref_activite = :id_act AND ref_compte = :id_compte");
        $reqDel->execute([
            'id_act' => $idActivite,
            'id_compte' => $idCompte
        ]);
    }

    header('Location: ../../public/mes-inscriptions.php');
    exit();
}