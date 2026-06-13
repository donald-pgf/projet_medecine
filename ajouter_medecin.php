<?php
session_start();

if (!isset($_SESSION['nom']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "medecine");

if ($conn->connect_error) {
    die("Erreur connexion");
}

$message = "";

if (isset($_POST['ajouter'])) {
    $nom        = $_POST['nom'];
    $prenom     = $_POST['prenom'];
    $specialite = $_POST['specialite'];
    $telephone  = $_POST['telephone'];

    $stmt = $conn->prepare("INSERT INTO MEDECIN(nom, prenom, specialite, telephone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nom, $prenom, $specialite, $telephone);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "erreur";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Ajouter un médecin</title>
</head>
<body>

<div class="container" style="max-width:600px;margin-top:3rem">

    <!-- HEADER -->
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem">
        <a href="dashboard.php"
           style="background:#f3f4f6;color:#111827;padding:9px 16px;border-radius:8px;text-decoration:none;font-weight:600">
            ← Retour
        </a>
        <h1 style="font-size:22px;color:#0f2a1d">Ajouter un médecin</h1>
    </div>

    <?php if ($message === "erreur"): ?>
        <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:1.5rem">
            ⚠️ Une erreur est survenue. Veuillez réessayer.
        </div>
    <?php endif; ?>

    <div class="section">

        <form method="POST">

            <div class="form-group">
                <label>Nom</label>
                <input type="text"
                       name="nom"
                       placeholder="Ex: Dupont"
                       required>
            </div>

            <div class="form-group">
                <label>Prénom</label>
                <input type="text"
                       name="prenom"
                       placeholder="Ex: Jean"
                       required>
            </div>

            <div class="form-group">
                <label>Spécialité</label>
                <input type="text"
                       name="specialite"
                       placeholder="Ex: Médecine générale"
                       required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text"
                       name="telephone"
                       placeholder="+237 6XX XXX XXX"
                       required>
            </div>

            <button type="submit" name="ajouter" class="submit-btn">
                + Ajouter le médecin
            </button>

        </form>

    </div>
</div>

</body>
</html>