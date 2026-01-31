<?php
require_once("../config/login.php");
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "rh") {
    header("Location: ../connexion.php");
    exit;
}

if (isset($_GET["id"], $_GET["action"])) {
    $id = (int)$_GET["id"];
    $action = $_GET["action"];

    if (in_array($action, ["accepter", "refuser"])) {
        $nouveauStatut = $action === "accepter" ? "acceptée" : "refusée";
        $stmt = $pdo->prepare("UPDATE demandes SET statut = ? WHERE id = ?");
        $stmt->execute([$nouveauStatut, $id]);
    }
}

header("Location: gestion_demandes.php");
exit;
