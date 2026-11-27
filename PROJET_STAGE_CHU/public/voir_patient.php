<?php
session_start();
require_once "connexion.php";

/* 1. Vérifier la connexion du médecin */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];

/* Récupérer les informations du médecin connecté pour l'encadrement */
$sql_medecin = "SELECT nom, prenom, specialite FROM medecins WHERE id = ?";
$stmt_med = $conn->prepare($sql_medecin);
if ($stmt_med) {
    $stmt_med->bind_param("i", $medecin_id);
    $stmt_med->execute();
    $medecin_info = $stmt_med->get_result()->fetch_assoc();
    $stmt_med->close();
}

$nom_medecin = $medecin_info['nom'] ?? '';
$prenom_medecin = $medecin_info['prenom'] ?? '';
$specialite_medecin = $medecin_info['specialite'] ?? 'Médecin généraliste';

/* 2. Récupérer l'ID du patient depuis l'URL */
$patient_id = $_GET['id'] ?? null;

if (!$patient_id) {
    header("Location: patients.php");
    exit();
}

/* 3. Récupérer les informations du patient */
$sql_patient = "SELECT * FROM patients WHERE id = ? AND medecin_id = ?";
$stmt_p = $conn->prepare($sql_patient);
if (!$stmt_p) {
    die("Erreur de préparation SQL (Patient) : " . $conn->error);
}
$stmt_p->bind_param("ii", $patient_id, $medecin_id);
$stmt_p->execute();
$result_p = $stmt_p->get_result();

if ($result_p->num_rows === 0) {
    echo "Patient introuvable ou accès non autorisé.";
    exit();
}
$patient = $result_p->fetch_assoc();
$stmt_p->close();

/* 4. Récupérer les observations médicales du patient (tri par id pour éviter l'erreur de colonne) */
$sql_obs = "SELECT * FROM observations WHERE patient_id = ? ORDER BY id DESC";
$stmt_obs = $conn->prepare($sql_obs);
if (!$stmt_obs) {
    die("Erreur de préparation SQL (Observations) : " . $conn->error);
}
$stmt_obs->bind_param("i", $patient_id);
$stmt_obs->execute();
$result_obs = $stmt_obs->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MedAssist - Dossier du patient</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .doctor-profile-card {
            display: flex;
            align-items: center;
            background: white;
            padding: 8px 16px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(15,23,42,0.08);
            gap: 12px;
        }
        .doctor-avatar {
            width: 40px;
            height: 40px;
            background: #e0edff;
            color: #1478f5;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
        }
        .doctor-info .doc-name {
            display: block;
            color: #172554;
            font-size: 14px;
            font-weight: 700;
        }
        .doctor-info .doctor-speciality {
            display: block;
            color: #64748b;
            font-size: 12px;
        }
        .details-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(15,23,42,0.05);
            margin-bottom: 25px;
        }
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        .detail-item label {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 4px;
        }
        .detail-item span {
            color: #172554;
            font-size: 15px;
            font-weight: 600;
        }
        .btn-retour {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #64748b;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 20px;
            transition: background 0.2s;
        }
        .btn-retour:hover {
            background: #475569;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="logo">MedAssist</div>
    <nav>
        <a href="dashboard.php" class="menu"><i class="fa-solid fa-house"></i><span>Tableau de bord</span></a>
        <a href="patients.php" class="menu active"><i class="fa-solid fa-users"></i><span>Patients</span></a>
        <a href="ajouter_patient.php" class="menu"><i class="fa-solid fa-user-plus"></i><span>Ajouter un patient</span></a>
        <a href="rendez_vous.php" class="menu"><i class="fa-solid fa-calendar-days"></i><span>Rendez-vous</span></a>
        <a href="observations.php" class="menu"><i class="fa-solid fa-notes-medical"></i><span>Observations</span></a>
        <a href="suivi_medical.php" class="menu"><i class="fa-solid fa-heart-pulse"></i><span>Suivi médical</span></a>
        <a href="analyse_ia.php" class="menu"><i class="fa-solid fa-robot"></i><span>Analyse IA</span></a>
        <a href="rechercher.php" class="menu"><i class="fa-solid fa-magnifying-glass"></i><span>Rechercher</span></a>
        <a href="logout.php" class="menu"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></a>
    </nav>
</aside>

<!-- CONTENU PRINCIPAL -->
<main class="content">
    <div class="top-bar">
        <div>
            <h1>Dossier du patient</h1>
            <p>Informations détaillées et historique médical</p>
        </div>
        
        <!-- Encadrement du médecin connecté -->
        <div class="doctor-profile-card">
            <div class="doctor-avatar">
                <i class="fa-solid fa-user-doctor"></i>
            </div>
            <div class="doctor-info">
                <span class="doc-name">Dr. <?= htmlspecialchars($nom_medecin) ?> <?= htmlspecialchars($prenom_medecin) ?></span>
                <span class="doctor-speciality"><?= htmlspecialchars($specialite_medecin) ?></span>
            </div>
        </div>
    </div>

    <a href="patients.php" class="btn-retour"><i class="fa-solid fa-arrow-left"></i> Retour à la liste</a>

    <!-- Informations du patient -->
    <div class="details-card">
        <div class="details-grid">
            <div class="detail-item">
                <label>Numéro de dossier</label>
                <span><?= htmlspecialchars($patient['numero_dossier']) ?></span>
            </div>
            <div class="detail-item">
                <label>Nom</label>
                <span><?= htmlspecialchars($patient['nom']) ?></span>
            </div>
            <div class="detail-item">
                <label>Prénom</label>
                <span><?= htmlspecialchars($patient['prenom']) ?></span>
            </div>
            <div class="detail-item">
                <label>Date de naissance</label>
                <span><?= htmlspecialchars($patient['date_naissance'] ?? '-') ?></span>
            </div>
            <div class="detail-item">
                <label>Sexe</label>
                <span><?= htmlspecialchars($patient['sexe'] ?? '-') ?></span>
            </div>
            <div class="detail-item">
                <label>Groupe sanguin</label>
                <span><?= htmlspecialchars($patient['groupe_sanguin'] ?? '-') ?></span>
            </div>
            <div class="detail-item">
                <label>Allergies</label>
                <span><?= htmlspecialchars($patient['allergies'] ?? 'Aucune') ?></span>
            </div>
            <div class="detail-item">
                <label>Antécédents</label>
                <span><?= htmlspecialchars($patient['antecedents'] ?? 'Aucun') ?></span>
            </div>
        </div>
    </div>

    <!-- Observations médicales associées -->
    <h2>Observations médicales</h2>
    <br>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Observation</th>
                <th>Médicaments</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_obs->num_rows > 0) { ?>
                <?php while ($obs = $result_obs->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($obs['id']) ?></td>
                    <td><?= htmlspecialchars($obs['observation']) ?></td>
                    <td><?= htmlspecialchars($obs['medicaments'] ?? '-') ?></td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="3" style="text-align: center; color: #64748b; padding: 20px;">Aucune observation enregistrée pour ce patient.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

</body>
</html>