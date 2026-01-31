<?php
require_once("../config/login.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_utilisateur = $_SESSION["id"];
    $date_debut = $_POST["date_debut"];
    $date_fin = $_POST["date_fin"];
    $motif = $_POST["motif"];
    $type_conge = $_POST["type_conge"];

$stmt = $pdo->prepare("INSERT INTO demandes (id_utilisateur, date_debut, date_fin, motif, statut, type_conge, type_demande)
                       VALUES (?, ?, ?, ?, 'en attente', ?, 'conge')");
$stmt->execute([$id_utilisateur, $date_debut, $date_fin, $motif, $type_conge]);
// Exemple pour une demande de congé
$notif = $pdo->prepare("INSERT INTO notification (id_utilisateur, message) VALUES (?, ?)");
$notif->execute([$id_rh, "Nouvelle demande de congé de l'utilisateur ID $id_utilisateur."]);
 // Remplace 1 par l’ID du RH ou boucle sur tous les RH
    header("Location: ../dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demander un congé</title>
    <link rel="stylesheet" href="../style/demandes_conges.css">
</head>
<body>
    <h1>📅 Demander un congé</h1>
    <form method="POST">
        <label>Date de début : <input type="date" name="date_debut" required></label><br>
        <label>Date de fin : <input type="date" name="date_fin" required></label><br>
        <label>Type de congé :
    <select name="type_conge" required>
        <option value="">-- Sélectionner --</option>
        <option value="RTT">RTT</option>
        <option value="Congé payé">Congé payé</option>
        <option value="Sans solde">Sans solde</option>
        <option value="Maladie">Maladie</option>
        <option value="Maternité/Paternité">Maternité/Paternité</option>
    </select>
</label><br>
        <label>Motif :<br><textarea name="motif" required></textarea></label><br>
        <button type="submit">Envoyer la demande</button>
    </form>
    <a href="../dashboard.php">⬅️ Retour</a>
</body>
</html>
