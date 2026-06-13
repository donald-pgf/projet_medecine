<?php
session_start();

if (!isset($_SESSION['nom']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "medecine");

if ($conn->connect_error) {
    die("Erreur : " . $conn->connect_error);
}

$message = "";
$erreur  = "";

if (isset($_POST['ajouter'])) {
    $nom         = trim($_POST['nom']);
    $identifiant = trim($_POST['identifiant']);
    $mot_de_passe = trim($_POST['mot_de_passe']);
    $ville       = trim($_POST['ville']);
    $telephone   = trim($_POST['telephone']);

    // Vérifier si l'identifiant existe déjà
    $check = $conn->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?");
    $check->bind_param("s", $identifiant);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $erreur = "Cet identifiant existe déjà. Choisissez-en un autre.";
    } else {
        $stmt = $conn->prepare("INSERT INTO utilisateurs 
            (nom, identifiant, mot_de_passe, role, ville, telephone)
            VALUES (?, ?, ?, 'client', ?, ?)");
        $stmt->bind_param("sssss", $nom, $identifiant, $mot_de_passe, $ville, $telephone);

        if ($stmt->execute()) {
            $message = "success";
        } else {
            $erreur = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Nouveau patient</title>
</head>
<body>
<div class="container" style="max-width:600px;margin-top:3rem">

    <!-- HEADER -->
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem">
        <a href="patients.php"
           style="background:#f3f4f6;color:#111827;padding:9px 16px;border-radius:8px;text-decoration:none;font-weight:600">
            ← Retour
        </a>
        <h1 style="font-size:22px;color:#0f2a1d">Nouveau patient</h1>
    </div>

    <?php if ($message === "success"): ?>
        <div style="background:#dcfce7;color:#166534;padding:14px 16px;border-radius:10px;margin-bottom:1.5rem;text-align:center">
            ✅ Patient ajouté avec succès !
            <br>
            <a href="patients.php"
               style="color:#166534;font-weight:600;text-decoration:underline;margin-top:6px;display:inline-block">
                Voir la liste des patients
            </a>
        </div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div style="background:#fee2e2;color:#991b1b;padding:14px 16px;border-radius:10px;margin-bottom:1.5rem">
            ⚠️ <?php echo htmlspecialchars($erreur); ?>
        </div>
    <?php endif; ?>

    <div class="section">
        <form method="POST">

            <h3 style="font-size:14px;font-weight:700;color:#375534;text-transform:uppercase;
                       letter-spacing:.06em;margin-bottom:1.2rem;padding-bottom:8px;
                       border-bottom:1px solid #e5e7eb">
                Informations personnelles
            </h3>

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text"
                       name="nom"
                       placeholder="Ex: Jean Dupont"
                       required>
            </div>

            <div class="form-group">
                <label>Ville</label>
                <input type="text"
                       name="ville"
                       placeholder="Ex: Douala"
                       required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text"
                       name="telephone"
                       placeholder="+237 6XX XXX XXX"
                       required>
            </div>

            <h3 style="font-size:14px;font-weight:700;color:#375534;text-transform:uppercase;
                       letter-spacing:.06em;margin:1.5rem 0 1.2rem;padding-bottom:8px;
                       border-bottom:1px solid #e5e7eb">
                Accès au compte
            </h3>

            <div class="form-group">
                <label>Identifiant</label>
                <input type="text"
                       name="identifiant"
                       placeholder="Ex: jean.dupont"
                       required>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <input type="text"
                       name="mot_de_passe"
                       placeholder="Ex: 1234"
                       required>
            </div>

            <button type="submit" name="ajouter" class="submit-btn">
                + Enregistrer le patient
            </button>

        </form>
    </div>

</div>
</body>
</html>