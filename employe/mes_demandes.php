<?php 
require_once("../config/login.php");
session_start();

$id_utilisateur = $_SESSION["id"] ?? null;

if (!$id_utilisateur) {
    header("Location: ../connexion.php");
    exit();
}

// Récupération des demandes de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM demandes WHERE id_utilisateur = ? ORDER BY date_creation DESC");
$stmt->execute([$id_utilisateur]);
$demandes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes demandes</title>
    <link rel="stylesheet" href="../style/mes_demandes.css?v=2.0">
</head>
<body>
    <h1>📄 Mes demandes</h1>

    <?php if (empty($demandes)): ?>
        <p>Aucune demande trouvée.</p>
    <?php else: ?>
        <?php
        $demandes_conges = array_filter($demandes, fn($d) => $d["type_demande"] === "conge");
        $demandes_augmentations = array_filter($demandes, fn($d) => $d["type_demande"] === "augmentation");
        ?>

        <?php if (!empty($demandes_conges)): ?>
            <h2>📅 Congés</h2>
            <table>
                <tr>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Type</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($demandes_conges as $demande): ?>
                    <tr>
                        <td><?= htmlspecialchars($demande["date_debut"]) ?></td>
                        <td><?= htmlspecialchars($demande["date_fin"]) ?></td>
                        <td><?= htmlspecialchars($demande["type_conge"]) ?></td>
                        <td><?= htmlspecialchars($demande["motif"]) ?></td>
                        <td><span class="status <?= strtolower(str_replace(' ', '-', $demande["statut"])) ?>">
                            <?= htmlspecialchars($demande["statut"]) ?></span>
                        </td>
                        <td>
                            <?php if ($demande["statut"] === "en attente"): ?>
                                <a href="annuler_demande.php?id=<?= $demande["id"] ?>" onclick="return confirm('Annuler cette demande ?')">❌ Annuler</a>
                            <?php else: ?> - <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <?php if (!empty($demandes_augmentations)): ?>
            <h2>💰 Augmentations</h2>
            <table>
                <tr>
                    <th>Montant (€)</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($demandes_augmentations as $demande): ?>
                    <tr>
                        <td><?= htmlspecialchars($demande["montant"]) ?></td>
                        <td><?= htmlspecialchars($demande["motif"]) ?></td>
                        <td><span class="status <?= strtolower(str_replace(' ', '-', $demande["statut"])) ?>">
                            <?= htmlspecialchars($demande["statut"]) ?></span>
                        </td>
                        <td>
                            <?php if ($demande["statut"] === "en attente"): ?>
                                <a href="../../employe/annuler_augmentation.php?id=<?= $demande["id"] ?>" onclick="return confirm('Annuler cette demande ?')">❌ Annuler</a>
                            <?php else: ?> - <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <a href="../dashboard.php" class="retour">⬅️ Retour</a>
</body>
</html>
