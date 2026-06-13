<?php
session_start();
require 'db.php';

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $conn = mysqli_connect("localhost", "root", "", "medecine");

    $sql = "SELECT * FROM utilisateurs WHERE identifiant = '$identifiant' AND mot_de_passe = '$mot_de_passe'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['nom']  = $user['nom'];
        $_SESSION['role'] = $user['role'];

        // Redirection selon le rôle
        if ($user['role'] === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: reservation.php");
        }
        exit();
    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="connexion.css">
    <title>Connexion — Centre de Santé</title>
</head>
<body>

<div class="page-wrapper">

    <div class="connexion-box">

        <div class="connexion-logo">✚</div>
        <h1>Mon Centre de Santé</h1>
        <p class="connexion-sub">Connectez-vous à votre espace</p>

        <?php if ($erreur): ?>
            <div class="erreur-msg">⚠️ <?php echo $erreur; ?></div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label for="identifiant">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" placeholder="Votre identifiant" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="*****" required>
            </div>

            <button type="submit">Se connecter</button>

        </form>

        <a href="index.html" class="retour-lien">← Retour au site</a>

    </div>

</div>

</body>
</html>