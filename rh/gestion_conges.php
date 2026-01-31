<?php
require_once("../config/login.php"); 
session_start();

$demandes = [];
try {
    $stmt = $pdo->query("
        SELECT u.nom, u.email, u.telephone, d.date_debut, d.date_fin, d.motif, d.type_conge, d.id, d.statut
        FROM demandes d
        JOIN utilisateur u ON d.id_utilisateur = u.id
        WHERE d.type_demande = 'conge'
        ORDER BY d.date_debut DESC
    ");

    $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demandes de congés</title>
    <link rel="stylesheet" href="../style/gestion_conges.css">
</head>
<body>
    <h1>📋 Demandes de congés</h1>

    <table border="1">
        <tr>
            <th>Employé</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Raison</th>
            <th>Type de congé</th>
            <th>Actions</th>
        </tr>
        <?php if (!empty($demandes)): ?>
            <?php foreach ($demandes as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d["nom"]) ?></td>
                    <td><?= htmlspecialchars($d["email"]) ?></td>
                    <td><?= htmlspecialchars($d["telephone"]) ?></td>
                    <td><?= htmlspecialchars($d["date_debut"]) ?></td>
                    <td><?= htmlspecialchars($d["date_fin"]) ?></td>
                    <td><?= htmlspecialchars($d["motif"]) ?></td>
                    <td><?= htmlspecialchars($d["type_conge"]) ?></td>
                    <td>
                        <?php if (strtolower(trim($d["statut"])) === "en attente"): ?>
                            <a href="approuver_conge.php?id=<?= $d["id"] ?>">✅ Approuver</a>
                            <a href="refuser_conge.php?id=<?= $d["id"] ?>">❌ Refuser</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8">Aucune demande enregistrée.</td></tr>
        <?php endif; ?>
    </table>

    <div class="retour">
        <a href="../dashboard.php" class="btn-return">⬅️ Retour au Dashboard</a>
    </div>
</body>
</html>
