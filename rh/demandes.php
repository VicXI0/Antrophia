<?php
session_start();
require_once('../config/login.php');

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "rh") {
    header("Location: ../connexion.php");
    exit;
}

// Récupérer les congés
$req_conges = $pdo->query("SELECT c.*, u.nom, u.prenom FROM conge JOIN utilisateur u ON c.id_utilisateur = u.id");
$conges = $req_conges->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les augmentations
$req_augmentations = $pdo->query("SELECT a.*, u.nom, u.prenom FROM augmentation a JOIN utilisateur u ON a.id_utilisateur = u.id");
$augmentations = $req_augmentations->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demandes - Employé</title>
    <link rel="stylesheet" href="../style/demandes.css">
</head>
<body>
    <h1>📋 Toutes les demandes des employés</h1>

    <h2>📅 Demandes de congés</h2>
    <table>
        <tr>
            <th>Nom</th><th>Prénom</th><th>Début</th><th>Fin</th><th>Statut</th><th>Actions</th>
        </tr>
        <?php foreach ($conges as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['nom']) ?></td>
            <td><?= htmlspecialchars($c['prenom']) ?></td>
            <td><?= $c['date_debut'] ?></td>
            <td><?= $c['date_fin'] ?></td>
            <td><?= ucfirst($c['statut']) ?></td>
            <td>
                <?php if ($c['statut'] === 'en attente'): ?>
                    <a href="traiter_conge.php?id=<?= $c['id'] ?>&action=accepter">✅</a>
                    <a href="traiter_conge.php?id=<?= $c['id'] ?>&action=refuser">❌</a>
                <?php endif; ?>
                <a href="supprimer_conge.php?id=<?= $c['id'] ?>">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>💰 Demandes d’augmentations</h2>
    <table>
        <tr>
            <th>Nom</th><th>Prénom</th><th>Montant</th><th>Statut</th><th>Actions</th>
        </tr>
        <?php foreach ($augmentations as $a): ?>
        <tr>
            <td><?= htmlspecialchars($a['nom']) ?></td>
            <td><?= htmlspecialchars($a['prenom']) ?></td>
            <td><?= $a['montant'] ?> €</td>
            <td><?= ucfirst($a['statut']) ?></td>
            <td>
                <?php if ($a['statut'] === 'en attente'): ?>
                    <a href="traiter_augmentation.php?id=<?= $a['id'] ?>&action=accepter">✅</a>
                    <a href="traiter_augmentation.php?id=<?= $a['id'] ?>&action=refuser">❌</a>
                <?php endif; ?>
                <a href="supprimer_augmentation.php?id=<?= $a['id'] ?>">🗑️</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
