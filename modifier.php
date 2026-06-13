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

if (!isset($_GET['id'])) {
    header("Location: dashboard_admin.php");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM MEDECIN WHERE id_medecin = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$med = $stmt->get_result()->fetch_assoc();

if (!$med) {
    header("Location: dashboard_admin.php");
    exit();
}

$message = "";

if (isset($_POST['modifier'])) {
    $nom        = $_POST['nom'];
    $prenom     = $_POST['prenom'];
    $specialite = $_POST['specialite'];
    $telephone  = $_POST['telephone'];

    $update = $conn->prepare("UPDATE MEDECIN SET nom=?, prenom=?, specialite=?, telephone=? WHERE id_medecin=?");
    $update->bind_param("ssssi", $nom, $prenom, $specialite, $telephone, $id);

    if ($update->execute()) {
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
    <title>Modifier Médecin</title>
</head>
<body>

<div class="container" style="max-width:600px;margin-top:3rem">

    <!-- HEADER -->
    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem">
        <a href="dashboard.php"
           style="background:#f3f4f6;color:#111827;padding:9px 16px;border-radius:8px;text-decoration:none;font-weight:600">
            ← Retour
        </a>
        <h1 style="font-size:22px;color:#0f2a1d">Modifier un médecin</h1>
    </div>

    <?php if ($message === "erreur"): ?>
        <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:1.5rem">
            ⚠️ Une erreur est survenue. Veuillez réessayer.
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE -->
    <div class="section">

        <!-- INFO MÉDECIN EN HAUT -->
        <div style="display:flex;align-items:center;gap:14px;padding:16px;background:#eaf4ec;border-radius:10px;margin-bottom:1.5rem">
            <div style="width:50px;height:50px;border-radius:50%;background:#375534;color:white;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px">
                DR
            </div>
            <div>
                <div style="font-weight:700;color:#0f2a1d">
                    Dr. <?php echo htmlspecialchars($med['nom'] . ' ' . $med['prenom']); ?>
                </div>
                <div style="font-size:13px;color:#6b7280">
                    <?php echo htmlspecialchars($med['specialite']); ?>
                </div>
            </div>
        </div>

        <form method="POST">

            <div class="form-group">
                <label>Nom</label>
                <input type="text"
                       name="nom"
                       value="<?php echo htmlspecialchars($med['nom']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Prénom</label>
                <input type="text"
                       name="prenom"
                       value="<?php echo htmlspecialchars($med['prenom']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Spécialité</label>
                <input type="text"
                       name="specialite"
                       value="<?php echo htmlspecialchars($med['specialite']); ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="text"
                       name="telephone"
                       value="<?php echo htmlspecialchars($med['telephone']); ?>"
                       required>
            </div>

            <button type="submit" name="modifier" class="submit-btn">
                ✔ Enregistrer les modifications
            </button>

        </form>

    </div>
</div>

</body>
</html>