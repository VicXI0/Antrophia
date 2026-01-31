<?php
require_once "./config/login.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? '';
    $mot_de_passe = password_hash($_POST["mot_de_passe"] ?? '', PASSWORD_DEFAULT);
    $role = $_POST["role"] ?? 'Employé';
    $nom = $_POST["nom"] ?? '';
    $date_naissance = $_POST["date_naissance"] ?? '';
    $telephone = $_POST["telephone"] ?? '';

    $uploadDir = './uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $imageName = basename($_FILES['image']['name']);
        $imageTmpName = $_FILES['image']['tmp_name'];
        $imageSize = $_FILES['image']['size'];
        $imageType = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($imageType, $allowedTypes)) {
            if ($imageSize <= 5 * 1024 * 1024) {
                $destination = $uploadDir . $imageName;
                if (move_uploaded_file($imageTmpName, $destination)) {
                    // Enregistre l'utilisateur avec le chemin de l'image
                    $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, email, mot_de_passe, role, date_naissance, telephone, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$nom, $email, $mot_de_passe, $role, $date_naissance, $telephone, $destination]);
                    echo "Utilisateur enregistré avec succès.";
                } else {
                    echo "Erreur lors du téléchargement de l'image.";
                }
            } else {
                echo "La taille de l'image est trop grande (maximum 5 Mo).";
            }
        } else {
            echo "Type de fichier non autorisé. Veuillez télécharger une image (jpg, jpeg, png, gif, webp).";
        }
    } else {
        echo "Aucun fichier n'a été téléchargé ou une erreur s'est produite.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer un nouvel utilisateur</title>
    <link rel="stylesheet" href="./style/enregistrer.css?v=2.0">
</head>
<body>
    <h1>Enregistrer un nouvel utilisateur</h1>
    <p>Veuillez remplir le formulaire ci-dessous pour enregistrer un nouvel utilisateur.</p>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="nom" placeholder="Nom complet" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telephone" placeholder="Téléphone" required>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        <input type="date" name="date_naissance" required>
        <select name="role">
            <option value="Employé">Employé</option>
            <option value="RH">RH</option>
        </select>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Enregistrer</button>
    </form>
    <a href="./index.html" class="btn-return">Retour à l'accueil</a>
</body>
</html>
