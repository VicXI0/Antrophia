<?php
require_once("../config/login.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_utilisateur = $_SESSION["id"];
    $montant = $_POST["montant"];
    $motif = $_POST["motif"];

    // Insertion dans la table "demandes"
    $stmt = $pdo->prepare("INSERT INTO demandes (id_utilisateur, montant, motif, statut, type_demande)
                           VALUES (?, ?, ?, 'en attente', 'augmentation')");
    $stmt->execute([$id_utilisateur, $montant, $motif]);

    header("Location: mes_demandes.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Augmentations</title>
    <link rel="stylesheet" href="../style/demander.css?v=2.0">
</head>
<body>
    <h1>💰 Demander une augmentation</h1>
    <form method="POST">
        <label>Montant demandé (€) : <input type="number" name="montant" required></label><br>
        <label>Motif :<br><textarea name="motif" required></textarea></label><br>
        <button type="submit">Envoyer la demande</button>
    </form>
    <a href="../dashboard.php">⬅️ Retour</a>
</body>
</html>
