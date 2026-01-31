<?php
require_once("config/login.php");
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

$nom = $_SESSION["nom"];
$fonction = $_SESSION["role"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?= ucfirst($fonction) ?></title>
    <link rel="stylesheet" href="./style/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>👤 Bienvenue, <?= htmlspecialchars($nom) ?> (<?= ucfirst($fonction) ?>)</h1>

        <div class="dashboard-content">
            <!-- Colonne principale -->
            <div class="dashboard-actions">
                <?php if (strtolower($fonction) === "rh"): ?>
                    <h2>📁 Veuillez regarder nos nouvelles demandes</h2>
                    <div class="card"><a href="rh/utilisateurs.php">👥 Gérer les employés</a></div>
                    <div class="card"><a href="rh/gestion_conges.php">📆 Voir les demandes de congés</a></div>
                    <div class="card"><a href="rh/gestion_augmentations.php">💰 Voir les demandes de salaires</a></div>
                <?php else: ?>
                    <h2>🛠️ Que voulez-vous faire Employé ?</h2>
                    <div class="card"><a href="employe/demander_conge.php">📆 Faire une demande de congé</a></div>
                    <div class="card"><a href="employe/demander_augmentation.php">💸 Demander une augmentation</a></div>
                    <div class="card"><a href="employe/mes_demandes.php">🗂️ Voir mes demandes</a></div>
                <?php endif; ?>

                <p class="logout"><a href="deconnexion.php">🔒 Déconnexion</a></p>
            </div>

            <!-- Colonne notifications -->
            <div class="notifications-sidebar">
                <h3>🔔 Notifications</h3>
                <?php if (empty($notifications)): ?>
                    <p>Aucune notification pour l’instant.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($notifications as $notif): ?>
                            <li class="<?= $notif['lu'] ? 'lu' : 'non-lu' ?>">
                                <?= htmlspecialchars($notif["message"]) ?>
                                <br><small><?= date("d/m/Y H:i", strtotime($notif["date_envoi"])) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
