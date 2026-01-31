<?php
require_once '../config/login.php';
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE demandes SET statut = 'Rejetée' WHERE id = ? AND type_demande = 'conge'");
    $stmt->execute([intval($_GET['id'])]);
}
header("Location: gestion_conges.php");
exit;
