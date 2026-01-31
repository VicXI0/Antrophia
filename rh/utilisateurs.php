<?php
require_once("../config/login.php");

$stmt = $pdo->query("SELECT * FROM utilisateur ORDER BY id DESC");
$utilisateurs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des utilisateurs</title>
    <link rel="stylesheet" href="../style/utilisateurs.css?v=2.0">
</head>
<body>
    <h1>Gestion des utilisateurs</h1>
    <a href="ajouter_utilisateur.php" class="ajout">➕ Ajouter un nouvel utilisateur</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Date de naissance</th>
                <th>Fonctions</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <tr>
                    <td><?= $utilisateur["id"] ?></td>
                    <td><?= htmlspecialchars($utilisateur["nom"]) ?></td>
                    <td><?= htmlspecialchars($utilisateur["email"]) ?></td>
                    <td><?= $utilisateur["date_naissance"] ?></td>
                    <td><?= ucfirst($utilisateur["role"]) ?></td>
                    <td>
                        <a href="modifier_statut.php">✏️ Modifier</a>
                        |
                        <a href="supprimer_utilisateur.php?id=<?= $utilisateur['id'] ?>" onclick="return confirm('Supprimer cet utilisateur ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
            <td colspan="7" style="text-align: center;">
                <a href="../dashboard.php" class="btn-return">Retour à l'acceuil</a>
            </td>
        </tr>
        </tbody>
    </table>
</body>
</html>
