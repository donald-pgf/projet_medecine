<?php
session_start();

if (!isset($_SESSION['nom']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

// =========================
// CONNEXION
// =========================
$conn = new mysqli("localhost", "root", "", "medecine");

if ($conn->connect_error) {
    die("Erreur : " . $conn->connect_error);
}

// =========================
// ACTIONS
// =========================
if (isset($_GET['confirmer'])) {
    $id = intval($_GET['confirmer']);
    $stmt = $conn->prepare("UPDATE RENDEZ_VOUS SET statut='confirmé' WHERE id_rdv=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['annuler'])) {
    $id = intval($_GET['annuler']);
    $stmt = $conn->prepare("UPDATE RENDEZ_VOUS SET statut='annulé' WHERE id_rdv=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $conn->prepare("DELETE FROM RENDEZ_VOUS WHERE id_rdv=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

// =========================
// RECHERCHE + FILTRE DATE
// =========================
$recherche   = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
$filtre_date = isset($_GET['date'])      ? trim($_GET['date'])      : '';

// =========================
// PAGINATION
// =========================
$limite = 5;
$page   = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$debut  = ($page - 1) * $limite;

// =========================
// CONSTRUCTION REQUÊTE
// =========================
$conditions = [];
$params     = [];
$types      = "";

if (!empty($recherche)) {
    $conditions[] = "(r.nom LIKE ? OR r.telephone LIKE ? OR r.ville LIKE ?)";
    $s = "%$recherche%";
    $params[] = $s;
    $params[] = $s;
    $params[] = $s;
    $types .= "sss";
}

if (!empty($filtre_date)) {
    $conditions[] = "r.date_rdv = ?";
    $params[] = $filtre_date;
    $types .= "s";
}

$where = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

// Requête paginée
$sql = "SELECT r.*, m.nom AS med_nom, m.prenom AS med_prenom, m.specialite
        FROM RENDEZ_VOUS r
        LEFT JOIN MEDECIN m ON r.id_medecin = m.id_medecin
        $where
        ORDER BY r.date_rdv DESC, r.heure DESC
        LIMIT ?, ?";

$all_params = array_merge($params, [$debut, $limite]);
$all_types  = $types . "ii";

$stmt = $conn->prepare($sql);
$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$resultats = $stmt->get_result();

// Total pour pagination
$sql_total  = "SELECT COUNT(*) AS total FROM RENDEZ_VOUS r $where";
$stmt_total = $conn->prepare($sql_total);
if (!empty($params)) {
    $stmt_total->bind_param($types, ...$params);
}
$stmt_total->execute();
$total       = $stmt_total->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $limite);

// =========================
// STATISTIQUES
// =========================
$total_clients  = $conn->query("SELECT COUNT(*) AS total FROM utilisateurs WHERE role='client'")->fetch_assoc()['total'];
$total_medecins = $conn->query("SELECT COUNT(*) AS total FROM MEDECIN")->fetch_assoc()['total'];
$rdv_jour       = $conn->query("SELECT COUNT(*) AS total FROM RENDEZ_VOUS WHERE date_rdv = CURDATE()")->fetch_assoc()['total'];

// =========================
// LISTE MÉDECINS
// =========================
$medecins = $conn->query("SELECT * FROM MEDECIN ORDER BY nom");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    <title>Dashboard Admin</title>
</head>
<body>
<div class="container">


 
    <div class="top-bar">
        <div>
            <h1>🏥 Dashboard Administrateur</h1>
            <p style="color:#6b7280;margin-top:4px">
                Bienvenue, <strong><?php echo htmlspecialchars($_SESSION['nom']); ?></strong>
                — <?php echo date('d/m/Y'); ?>
            </p>
        </div>
           <div style="display:flex;gap:10px">
    <a href="patients.php" class="btn btn-confirm">👤 Patients</a>
    <a href="index.html" class="btn btn-edit">🌐 Voir le site</a>
    <a href="logout.php" class="logout">Se déconnecter</a>
</div>
    </div>
<a href="rendez_vous.php" class="btn btn-confirm">📋 Rendez-vous</a>
  
    <div class="stats">
        <div class="card">
            <h3>📅 RDV du jour</h3>
            <p><?php echo $rdv_jour; ?></p>
        </div>
        <div class="card">
            <h3>📋 Total RDV</h3>
            <p><?php echo $total; ?></p>
        </div>
        <div class="card">
            <h3>👤 Clients</h3>
            <p><?php echo $total_clients; ?></p>
        </div>
        <div class="card">
            <h3>🩺 Médecins</h3>
            <p><?php echo $total_medecins; ?></p>
        </div>
    </div>

    <!-- SECTION RDV -->
    <div class="section">
        <h2>Liste des rendez-vous</h2>

        <!-- RECHERCHE + FILTRE -->
        <form method="GET" class="search-form">
            <input type="text"
                   name="recherche"
                   placeholder="🔍 Rechercher un patient..."
                   value="<?php echo htmlspecialchars($recherche); ?>">
            <input type="date"
                   name="date"
                   value="<?php echo htmlspecialchars($filtre_date); ?>">
            <button type="submit">Rechercher</button>
            <?php if (!empty($recherche) || !empty($filtre_date)): ?>
                <a href="dashboard.php"
                   style="padding:12px 16px;background:#6b7280;color:white;border-radius:8px;text-decoration:none">
                    ✘ Réinitialiser
                </a>
            <?php endif; ?>
        </form>

        <a href="ajouter_medecin.php" class="add-btn">+ Ajouter un médecin</a>

        <!-- TABLEAU RDV -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Ville</th>
                        <th>Téléphone</th>
                        <th>Médecin</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($resultats->num_rows > 0): ?>
                    <?php while ($rdv = $resultats->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($rdv['nom']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['ville']); ?></td>
                            <td><?php echo htmlspecialchars($rdv['telephone']); ?></td>
                            <td>
                                Dr. <?php echo htmlspecialchars($rdv['med_nom'] . ' ' . $rdv['med_prenom']); ?>
                                <br><small><?php echo htmlspecialchars($rdv['specialite']); ?></small>
                            </td>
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
                                    <?php if ($rdv['statut'] === 'en attente'): ?>
                                        <a href="?confirmer=<?php echo $rdv['id_rdv']; ?>"
                                           class="btn btn-confirm" title="Confirmer">✔</a>
                                        <a href="?annuler=<?php echo $rdv['id_rdv']; ?>"
                                           onclick="return confirm('Annuler ce RDV ?')"
                                           class="btn btn-cancel" title="Annuler">✘</a>
                                    <?php elseif ($rdv['statut'] === 'confirmé'): ?>
                                        <a href="?annuler=<?php echo $rdv['id_rdv']; ?>"
                                           onclick="return confirm('Annuler ce RDV ?')"
                                           class="btn btn-cancel" title="Annuler">✘</a>
                                    <?php endif; ?>
                                    <a href="?supprimer=<?php echo $rdv['id_rdv']; ?>"
                                       onclick="return confirm('Supprimer définitivement ce RDV ?')"
                                       class="btn btn-delete" title="Supprimer">🗑</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;color:#6b7280;padding:2rem">
                            Aucun rendez-vous trouvé.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i;
                   echo !empty($recherche) ? '&recherche='.urlencode($recherche) : '';
                   echo !empty($filtre_date) ? '&date='.urlencode($filtre_date) : ''; ?>"
                   class="<?php echo ($page == $i) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- SECTION MÉDECINS -->
    <div class="section">
        <h2>Liste des médecins</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Spécialité</th>
                    <th>Téléphone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($med = $medecins->fetch_assoc()): ?>
                <tr>
                    <td>Dr. <?php echo htmlspecialchars($med['nom']); ?></td>
                    <td><?php echo htmlspecialchars($med['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($med['specialite']); ?></td>
                    <td><?php echo htmlspecialchars($med['telephone']); ?></td>
                    <td>
                        <a href="modifier.php?id=<?php echo $med['id_medecin']; ?>"
                           class="btn btn-edit">Modifier</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>