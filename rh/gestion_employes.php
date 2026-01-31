<?php
require_once("../config/login.php");
session_start();

// Vérifie si l'utilisateur est connecté et est RH
if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "rh") {
    header("Location: ../connexion.php");
    exit();
}

// Récupérer la liste des employés
$stmt = $pdo->prepare("SELECT id, nom, email, fonction, date_naissance, role FROM utilisateur WHERE role= 'employe'");
$stmt->execute();
$employes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les employés</title>
    <link rel="stylesheet" href="../style/gestion_employes.css">
</head>
<body>
    <h1>👥 Liste des employés</h1>

    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Date de naissance</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($employes as $employe): ?>
            <tr>
                <td><?= htmlspecialchars($employe["nom"]) ?></td>
                <td><?= htmlspecialchars($employe["email"]) ?></td>
                <td><?= htmlspecialchars($employe["date_naissance"]) ?></td>
                <td><?= htmlspecialchars($employe["statut"]) ?></td>
                <td>
                    <a href="modifier_employe.php?id=<?= $employe["id"] ?>">✏️ Modifier</a> |
                    <a href="changer_statut.php?id=<?= $employe["id"] ?>">🔁 Changer statut</a> |
                    <a href="supprimer_employe.php?id=<?= $employe["id"] ?>" onclick="return confirm('Supprimer cet employé ?')">❌ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="ajouter_employe.php">➕ Ajouter un employé</a><br>
    <a href="../dashboard.php">⬅️ Retour au dashboard</a>
</body>
</html>
