<?php
require_once("../config/login.php");
session_start();

// Récupère l'identifiant de l'utilisateur depuis l'URL
$id = isset($_GET["id"]) ? $_GET["id"] : null;

// Vérifie si l'identifiant est présent
if (!$id) {
    afficherErreur("Identifiant utilisateur manquant.");
}

// Vérifie si l'identifiant est un entier
if (!filter_var($id, FILTER_VALIDATE_INT)) {
    afficherErreur("Identifiant utilisateur invalide.");
}

// Récupère l'utilisateur
$stmt = $pdo->prepare("SELECT nom, statut FROM utilisateur WHERE id = ?");
$stmt->execute([$id]);
$utilisateur = $stmt->fetch();

// Vérifie si l'utilisateur existe
if (!$utilisateur) {
    afficherErreur("Utilisateur introuvable.");
}

$ancien_statut = $utilisateur["statut"];
$nouveau_statut = ($ancien_statut === "actif") ? "suspendu" : "actif";

// Met à jour le statut
$stmt = $pdo->prepare("UPDATE utilisateur SET statut = ? WHERE id = ?");
$stmt->execute([$nouveau_statut, $id]);

// Affichage d'un message temporaire avant redirection
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statut modifié</title>
    <meta http-equiv="refresh" content="2;URL=gestion_employes.php">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef9f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .message-box {
            background-color: #d4edda;
            padding: 30px 50px;
            border: 2px solid #28a745;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .message-box h2 {
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h2>✅ Statut de <?= htmlspecialchars($utilisateur["nom"]) ?> modifié avec succès !</h2>
        <p>Redirection vers la gestion des employés...</p>
    </div>
</body>
</html>

<?php
// Fonction pour afficher une erreur stylée
function afficherErreur($message) {
    echo <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Erreur</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fdecea;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #721c24;
        }
        .error-box {
            background-color: #f8d7da;
            padding: 30px 50px;
            border: 2px solid #f5c6cb;
            border-radius: 8px;
            text-align: center;
        }
        .error-box h2 {
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="error-box">
        <h2>❌ Erreur :</h2>
        <p>$message</p>
        <br>
        <a href="../rh/utilisateurs.php">⬅️ Retour à la gestion des employés</a>
    </div>
</body>
</html>
HTML;
    exit(); // Arrête l'exécution du script après avoir affiché l'erreur
}
?>
