<?php
require_once("../config/login.php");
session_start();

$demandes = [];

try {
    $stmt = $pdo->prepare("
        SELECT d.id, d.id_utilisateur, d.montant, d.motif, d.statut, u.nom
        FROM demandes d
        JOIN utilisateur u ON d.id_utilisateur = u.id
        WHERE d.type_demande = 'augmentation'
        ORDER BY d.date_creation DESC
    ");
    $stmt->execute();
    $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Augmentations</title>
    <link rel="stylesheet" href="../style/gestion_augmentations.css?v=2.0">
</head>
<body>
    <h1>💰 Gestion des Augmentations</h1>

    <table border="1">
        <tr>
            <th>Employé</th>
            <th>Montant (€)</th>
            <th>Motif</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
        <?php if (!empty($demandes)): ?>
            <?php foreach ($demandes as $demande): ?>
                <tr>
                    <td><?= htmlspecialchars($demande["nom"]) ?></td>
                    <td><?= htmlspecialchars($demande["montant"]) ?> €</td>
                    <td><?= htmlspecialchars($demande["motif"]) ?></td>
                    <td><?= htmlspecialchars($demande["statut"]) ?></td>
                    <td>
                        <?php if ($demande["statut"] === "en attente"): ?>
                            <a href="approuver_augmentation.php?id=<?= $demande["id"] ?>" onclick="return confirm('Approuver cette demande ?')">✅ Approuver</a>
                            <a href="refuser_augmentation.php?id=<?= $demande["id"] ?>" onclick="return confirm('Refuser cette demande ?')">❌ Refuser</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Aucune demande d'augmentation trouvée.</td></tr>
        <?php endif; ?>
    </table>

    <p><a href="../dashboard.php">🔙 Retour au tableau de bord</a></p>
</body>
</html>
