<?php
require_once("../config/login.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = $_POST["nom"];
    $email = $_POST["email"];
    $mdp = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);
    $role = $_POST["role"];
    $naissance = $_POST["date_naissance"];
    $telephone = $_POST["telephone"];

    // Vérifier si l'email existe déjà
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email");
    $checkStmt->execute([":email" => $email]);
    $count = $checkStmt->fetchColumn();

    if ($count > 0) {
        $erreur = "L'email est déjà utilisé.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, email, mot_de_passe, role, date_naissance, telephone)
                               VALUES (:nom, :email, :mdp, :role, :naissance, :telephone)");
        $stmt->execute([
            ":nom" => $nom,
            ":email" => $email,
            ":mdp" => $mdp,
            ":role" => $role,
            ":naissance" => $naissance,
            ":telephone" => $telephone
        ]);

        header("Location: gestion_employes.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
    <link rel="stylesheet" href="../style/ajouter_utilisateur.css">
</head>
<body>
    <div class="container">
        <h1>➕ Ajouter un utilisateur</h1>
        <?php if (isset($erreur)): ?>
            <p class="error-message"><?= $erreur ?></p>
        <?php endif; ?>
        <form method="POST">
            <label>Nom :
                <input type="text" name="nom" required>
            </label>

            <label>Email :
                <input type="email" name="email" required>
            </label>

            <label>Mot de passe :
                <input type="password" name="mot_de_passe" required>
            </label>

            <label>Date de naissance :
                <input type="date" name="date_naissance" required>
            </label>

            <label>Téléphone :
                <input type="text" name="telephone" required>
            </label>

            <label>Rôle :
                <select name="role" required>
                    <option value="employe">Employé</option>
                    <option value="rh">RH</option>
                </select>
            </label>

            <div class="buttons">
                <button type="submit" class="btn-primary">Ajouter</button>
                <a href="../dashboard.php" class="btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</body>
</html>
