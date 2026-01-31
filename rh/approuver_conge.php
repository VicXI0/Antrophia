<?php
require_once '../config/login.php'; // Connexion PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_demande'])) {
    $id_demande = intval($_POST['id_demande']);
    $status = $_POST['action'] === 'approuver' ? 'Approuvée' : 'Rejetée';

    $stmt = $pdo->prepare("UPDATE demandes SET statut = ? WHERE id = ? AND type_demande = 'conge'");
    $stmt->execute([$status, $id_demande]);
}

$stmt = $pdo->prepare("SELECT d.id, u.nom, u.email, u.telephone, d.date_debut, d.date_fin, d.motif, d.statut
                       FROM demandes d
                       JOIN utilisateur u ON d.id_utilisateur = u.id
                       WHERE d.type_demande = 'conge' AND d.statut = 'En attente'");
$stmt->execute();
$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Approuver les congés</title>
</head>
<body>
    <h1>Approuver les demandes de congé</h1>
    <table border="1">
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Date début</th><th>Date fin</th><th>Motif</th><th>Actions</th></tr>
        <?php foreach ($demandes as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nom']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telephone']) ?></td>
                <td><?= htmlspecialchars($row['date_debut']) ?></td>
                <td><?= htmlspecialchars($row['date_fin']) ?></td>
                <td><?= htmlspecialchars($row['motif']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="id_demande" value="<?= $row['id'] ?>">
                        <button name="action" value="approuver">Approuver</button>
                        <button name="action" value="rejeter">Rejeter</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
