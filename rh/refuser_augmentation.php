<?php
require_once("../config/login.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $pdo->prepare("UPDATE demandes SET statut = 'refusée' WHERE id = ? AND type_demande = 'augmentation'");
    $stmt->execute([$id]);
}

header("Location: gestion_augmentations.php");
exit();
?>