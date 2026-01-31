<?php
require_once '../config/login.php'; // Connexion PDO
session_start();

// Vérification de la connexion
if (!isset($pdo)) {
    die("Erreur : Connexion à la base de données non établie.");
}

$message = "";
$messageType = ""; // Pour différencier les types de messages (succès/erreur)

// Traitement du formulaire d'approbation ou refus
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_demande'], $_POST['action'])) {
    $id_demande = intval($_POST['id_demande']);
    $statut = ($_POST['action'] === 'approuver') ? 'Approuvée' : 'Refusée';

    try {
        $stmt = $pdo->prepare("UPDATE demandes SET statut = ? WHERE id = ? AND type_demande = 'augmentation'");
        if ($stmt->execute([$statut, $id_demande])) {
            $message = "La demande a été mise à jour avec succès.";
            $messageType = "success";
        } else {
            $message = "Erreur lors de la mise à jour de la demande.";
            $messageType = "error";
        }
    } catch (PDOException $e) {
        $message = "Erreur : " . $e->getMessage();
        $messageType = "error";
    }
}

// Récupération des demandes d'augmentation en attente
try {
    $stmt = $pdo->prepare("
        SELECT d.id, u.nom, u.email, u.telephone, d.montant, d.motif, d.statut, d.date_creation
        FROM demandes d
        JOIN utilisateur u ON d.id_utilisateur = u.id
        WHERE d.type_demande = 'augmentation'
        ORDER BY d.date_creation DESC
    ");
    $stmt->execute();
    $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des demandes : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Approuver les augmentations</title>
    <link rel="stylesheet" href="../style/approuver_augmentation.css">
</head>
<body>
    <h1>💼 Approuver les demandes d'augmentation</h1>

    <?php if (!empty($message)): ?>
        <div class="message <?= $messageType ?>">
            <strong><?= htmlspecialchars($message) ?></strong>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Montant</th>
                <th>Motif</th>
                <th>Statut</th>
                <th>Date de création</th>
                <th>Décision</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($demandes)): ?>
                <?php foreach ($demandes as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['telephone']) ?></td>
                        <td><?= htmlspecialchars($row['montant']) ?> €</td>
                        <td><?= htmlspecialchars($row['motif']) ?></td>
                        <td><?= htmlspecialchars($row['statut']) ?></td>
                        <td><?= htmlspecialchars($row['date_creation']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id_demande" value="<?= $row['id'] ?>">
                                <button type="submit" name="action" value="approuver">✅ Approuver</button>
                                <button type="submit" name="action" value="rejeter">❌ Refuser</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9">Aucune demande d’augmentation en attente.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="retour">
        <button type="button" onclick="window.location.href='dashboard.php'">⬅️ Retour au Dashboard</button>
    </div>
</body>
</html>
