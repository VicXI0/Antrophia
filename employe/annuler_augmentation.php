<?php
session_start();
require_once "../config/login.php";
if (!isset($_SESSION["user_id"])) exit("Accès refusé");

$id = $_GET["id"] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM augmentation WHERE id = ? AND id_utilisateur = ? AND statut = 'En attente'");
    $stmt->execute([$id, $_SESSION["user_id"]]);
}
header("Location: mes_augmentations.php");
exit;
