<?php
session_start();

if (!isset($_SESSION['nom'])) {
    header("Location: db.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "medecine");
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = $_POST['nom'];
    $ville     = $_POST['ville'];
    $telephone = $_POST['telephone'];
    $medecin   = $_POST['id_medecin'];
    $date      = $_POST['date_rdv'];
    $heure     = $_POST['heure'];
    $motif     = $_POST['motif'];

    $sql = "INSERT INTO RENDEZ_VOUS (nom, ville, telephone, id_medecin, date_rdv, heure, motif, statut)
            VALUES ('$nom', '$ville', '$telephone', '$medecin', '$date', '$heure', '$motif', 'en attente')";

    if (mysqli_query($conn, $sql)) {
        $message = "success";
    } else {
        $message = "erreur";
    }
}

$medecins = mysqli_query($conn, "SELECT * FROM MEDECIN");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="reservation.css">
    <title>Prendre un rendez-vous</title>
</head>
<body>

<div class="page-wrapper">
    <div class="reservation-box">

        <div class="res-header">
            <div class="res-logo">✚</div>
            <h1>Prendre un rendez-vous</h1>
            <p>Bonjour <strong><?php echo $_SESSION['nom']; ?></strong>, remplissez le formulaire ci-dessous.</p>
        </div>

        <?php if ($message === "success"): ?>
            <div class="msg-success">✅ Votre rendez-vous a été enregistré avec succès !</div>
        <?php elseif ($message === "erreur"): ?>
            <div class="msg-erreur">⚠️ Une erreur est survenue. Veuillez réessayer.</div>
        <?php endif; ?>

        <form method="POST" action="">

            <h3 class="form-section-title">Vos informations</h3>

            <div class="form-row">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom"
                           value="<?php echo $_SESSION['nom']; ?>"
                           required>
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville"
                           value="<?php echo isset($_SESSION['ville']) ? $_SESSION['ville'] : ''; ?>"
                           placeholder="Votre ville" required>
                </div>
            </div>

            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone"
                       value="<?php echo isset($_SESSION['telephone']) ? $_SESSION['telephone'] : ''; ?>"
                       placeholder="+237 6XX XXX XXX" required>
            </div>

            <h3 class="form-section-title">Votre rendez-vous</h3>

            <div class="form-group">
                <label>Médecin</label>
                <select name="id_medecin" required>
                    <option value="">-- Choisir un médecin --</option>
                    <?php while ($med = mysqli_fetch_assoc($medecins)): ?>
                        <option value="<?php echo $med['id_medecin']; ?>">
                            Dr. <?php echo $med['nom']; ?> <?php echo $med['prenom']; ?>
                            — <?php echo $med['specialite']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date_rdv"
                           min="<?php echo date('Y-m-d'); ?>"
                           required>
                </div>
                <div class="form-group">
                    <label>Heure</label>
                    <select name="heure" required>
                        <option value="">-- Choisir --</option>
                        <option>08h00</option>
                        <option>08h30</option>
                        <option>09h00</option>
                        <option>09h30</option>
                        <option>10h00</option>
                        <option>10h30</option>
                        <option>11h00</option>
                        <option>11h30</option>
                        <option>14h00</option>
                        <option>14h30</option>
                        <option>15h00</option>
                        <option>15h30</option>
                        <option>16h00</option>
                        <option>16h30</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Motif de consultation</label>
                <textarea name="motif" rows="4"
                          placeholder="Décrivez brièvement votre motif..."
                          required></textarea>
            </div>

            <button type="submit">Confirmer le rendez-vous</button>

        </form>

        <a href="index.html" class="retour-lien">← Retour au site</a>

    </div>
</div>

</body>
</html>