<?php
session_start();
require_once('../config/login.php');


if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "rh") {
    header("Location: ../connexion.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: utilisateurs.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
$stmt->execute([':id' => $id]);
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utilisateur) {
    header("Location: utilisateurs.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $role = $_POST["role"];
    $naissance = $_POST["date_naissance"];

    $update = $pdo->prepare("UPDATE utilisateurs SET nom = :nom, prenom = :prenom, email = :email, role = :role, date_naissance = :naissance WHERE id = :id");
    $update->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':role' => $role,
        ':naissance' => $naissance,
        ':id' => $id
    ]);

    header("Location: utilisateurs.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier utilisateur</title>
    <link rel="stylesheet" href="../style/modifier_utilisateur.css">
</head>
<body>
    <h1>Modifier un utilisateur</h1>
    <form method="post">
        <label>Nom : <input type="text" name="nom" value="<?= htmlspecialchars($utilisateur['nom']) ?>" required></label><br>
        <label>Prénom : <input type="text" name="prenom" value="<?= htmlspecialchars($utilisateur['prenom']) ?>" required></label><br>
        <label>Email : <input type="email" name="email" value="<?= htmlspecialchars($utilisateur['email']) ?>" required></label><br>
        <label>Rôle :
            <select name="role">
                <option value="employe" <?= $utilisateur['role'] === 'employe' ? 'selected' : '' ?>>Employé</option>
                <option value="rh" <?= $utilisateur['role'] === 'rh' ? 'selected' : '' ?>>RH</option>
            </select>
        </label><br>
        <label>Date de naissance : <input type="date" name="date_naissance" value="<?= $utilisateur['date_naissance'] ?>" required></label><br>
        <button type="submit">Enregistrer</button>
    </form>
    <a href="utilisateurs.php">⬅️ Retour</a>
</body>
</html>
