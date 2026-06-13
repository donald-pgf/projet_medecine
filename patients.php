<?php
session_start();

if (!isset($_SESSION['nom']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
}


$conn = new mysqli("localhost", "root", "", "medecine");

if ($conn->connect_error) {
    die("Erreur : " . $conn->connect_error);
}

// =========================
// SUPPRIMER UN PATIENT
// =========================
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $conn->prepare("DELETE FROM utilisateurs WHERE id=? AND role='client'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: patients.php");
    exit();
}

// =========================
// RECHERCHE
// =========================
$recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';

if (!empty($recherche)) {
    $s = "%$recherche%";
    $stmt = $conn->prepare("SELECT * FROM utilisateurs 
        WHERE role='client' AND (nom LIKE ? OR ville LIKE ? OR telephone LIKE ?)
        ORDER BY nom");
    $stmt->bind_param("sss", $s, $s, $s);
    $stmt->execute();
    $patients = $stmt->get_result();
} else {
    $patients = $conn->query("SELECT * FROM utilisateurs WHERE role='client' ORDER BY nom");
}

$total = $patients->num_rows;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Liste des patients</title>
</head>
<body>
<div class="container">

    <!-- HEADER -->
    <div class="top-bar">
        <div>
            <h1>👤 Liste des patients</h1>
            <p style="color:#6b7280;margin-top:4px">
                <strong><?php echo $total; ?></strong> patient(s) enregistré(s)
            </p>
        </div>
        <div style="display:flex;gap:10px">
            <a href="dashboard.php" class="btn btn-edit">← Dashboard</a>
            <a href="nouveau_patient.php" class="add-btn" style="margin:0">+ Nouveau patient</a>
            <a href="logout.php" class="logout">Se déconnecter</a>
        </div>
    </div>

    <div class="section">
        <h2>Patients enregistrés</h2>

        <!-- RECHERCHE -->
        <form method="GET" class="search-form">
            <input type="text"
                   name="recherche"
                   placeholder="🔍 Rechercher par nom, ville, téléphone..."
                   value="<?php echo htmlspecialchars($recherche); ?>">
            <button type="submit">Rechercher</button>
            <?php if (!empty($recherche)): ?>
                <a href="patients.php"
                   style="padding:12px 16px;background:#6b7280;color:white;border-radius:8px;text-decoration:none">
                    ✘ Réinitialiser
                </a>
            <?php endif; ?>
        </form>

        <!-- TABLEAU -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Identifiant</th>
                        <th>Ville</th>
                        <th>Téléphone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($total > 0): ?>
                    <?php $i = 1; while ($p = $patients->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><strong><?php echo htmlspecialchars($p['nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($p['identifiant']); ?></td>
                            <td><?php echo htmlspecialchars($p['ville'] ?? '—'); ?></td>
                            <td><?php echo htmlspecialchars($p['telephone'] ?? '—'); ?></td>
                            <td>
                                <div class="actions">
                                    <a href="supprimer_patient.php?id=<?php echo $p['id']; ?>"
                                       onclick="return confirm('Supprimer ce patient ?')"
                                       class="btn btn-delete">🗑 Supprimer</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;color:#6b7280;padding:2rem">
                            Aucun patient trouvé.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>