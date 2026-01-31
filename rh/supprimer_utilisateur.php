<?php
require_once '../config/login.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: utilisateurs.php?message=ID manquant.");
    exit;
}

$id = intval($_GET['id']);

try {
    // Supprimer les demandes liées à l'utilisateur
    $stmt1 = $pdo->prepare("DELETE FROM demandes WHERE id_utilisateur = ?");
    $stmt1->execute([$id]);

    // Supprimer l'utilisateur
    $stmt2 = $pdo->prepare("DELETE FROM utilisateur WHERE id = ?");
    $stmt2->execute([$id]);

    header("Location: utilisateurs.php?message=Utilisateur supprimé avec succès.");
    exit;
} catch (PDOException $e) {
    // En cas d’erreur, redirige avec un message
    header("Location: utilisateurs.php?message=Erreur : " . urlencode($e->getMessage()));
    exit;
}
