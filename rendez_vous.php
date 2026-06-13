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

// =========================
// SUPPRIMER UN RDV
// =========================
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $conn->prepare("DELETE FROM RENDEZ_VOUS WHERE id_rdv=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: rendez_vous.php");
    exit();
}

// =========================
// RECHERCHE
// =========================
$recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';

if (!empty($recherche)) {
    $s = "%$recherche%";
    $stmt = $conn->prepare("SELECT r.*, m.nom AS med_nom, m.prenom AS med_prenom, m.specialite
        FROM RENDEZ_VOUS r
        LEFT JOIN MEDECIN m ON r.id_medecin = m.id_medecin
        WHERE r.nom LIKE ? OR r.ville LIKE ? OR m.nom LIKE ?
        ORDER BY r.date_rdv DESC");
    $stmt->bind_param("sss", $s, $s, $s);
    $stmt->execute();
    $rdvs = $stmt->get_result();
} else {
    $rdvs = $conn->query("SELECT r.*, m.nom AS med_nom, m.prenom AS med_prenom, m.specialite
        FROM RENDEZ_VOUS r
        LEFT JOIN MEDECIN m ON r.id_medecin = m.id_medecin
        ORDER BY r.date_rdv DESC");
}

$total = $rdvs->num_rows;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Rendez-vous</title>
</head>
<body>
<div class="container">

    <!-- HEADER -->
    <div class="top-bar">
        <div>
            <h1>📋 Liste des rendez-vous</h1>
            <p style="color:#6b7280;margin-top:4px">
                <strong><?php echo $total; ?></strong> rendez-vous enregistré(s)
            </p>
        </div>
        <div style="display:flex;gap:10px">
            <a href="dashboard.php" class="btn btn-edit">← Dashboard</a>
            <a href="logout.php" class="logout">Se déconnecter</a>
        </div>
    </div>

    <div class="section">
        <h2>Tous les rendez-vous</h2>

        <!-- RECHERCHE -->
        <form method="GET" class="search-form">
            <input type="text"
                   name="recherche"
                   placeholder="🔍 Rechercher par patient ou médecin..."
                   value="<?php echo htmlspecialchars($recherche); ?>">
            <button type="submit">Rechercher</button>
            <?php if (!empty($recherche)): ?>
                <a href="rendez_vous.php"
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
                        <th>Nom patient</th>
                        <th>Ville</th>
                        <th>Téléphone</th>
                        <th>Médecin</th>
                        <th>Spécialité</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($total > 0): ?>
                    <?php $i = 1; while ($rdv = $rdvs->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><strong><?php echo htmlspecialchars($rdv['nom']); ?></strong></td>
                            <td><?php echo htmlspecialchars($rdv['ville']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['telephone']); ?></td>
                            <td>Dr. <?php echo htmlspecialchars($rdv['med_nom'] . ' ' . $rdv['med_prenom']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['specialite']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['date_rdv']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['heure']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['motif']); ?></td>
                            <td>
                                <?php
                                $classe = 'en-attente';
                                if ($rdv['statut'] === 'confirmé') $classe = 'confirme';
                                elseif ($rdv['statut'] === 'annulé') $classe = 'annule';
                                ?>
                                <span class="badge <?php echo $classe; ?>">
                                    <?php echo htmlspecialchars($rdv['statut']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="?supprimer=<?php echo $rdv['id_rdv']; ?>"
                                       onclick="return confirm('Supprimer ce RDV ?')"
                                       class="btn btn-delete">🗑</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" style="text-align:center;color:#6b7280;padding:2rem">
                            Aucun rendez-vous trouvé.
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