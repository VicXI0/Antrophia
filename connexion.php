<?php
require_once("./config/login.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $mot_de_passe = $_POST["mot_de_passe"];

    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $stmt->execute([":email" => $email]);
    $utilisateur = $stmt->fetch();

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur["mot_de_passe"])) {
        $_SESSION["id"] = $utilisateur["id"];
        $_SESSION["nom"] = $utilisateur["nom"];
        $_SESSION["role"] = $utilisateur["role"];

        // ✅ Rediriger vers le tableau de bord
        header("Location: dashboard.php");
        exit();
    } else {
        $erreur = "Identifiants incorrects.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="./style/connexion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <div class="container">
        <div class="left"></div>
        <div class="right">
            <h1><i class="fa-solid fa-user fa-beat-fade"></i> Connexion</h1>
            <?php if (isset($erreur)) echo "<p>$erreur</p>"; ?>
            <form method="POST">
                <label>Email :</label>
                <input type="email" name="email" required>
                <label>Mot de passe :</label>
                <input type="password" name="mot_de_passe" required>
                <button type="submit">Se connecter</button>
                <button type="button" onclick="window.location.href='index.html'">Retour à l'accueil</button>
            </form>
        </div>
    </div>
</body>
</html>
