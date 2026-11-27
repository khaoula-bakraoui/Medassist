<?php
session_start();
require_once "connexion.php";

/* 1. Vérifier la connexion du médecin */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];
$observation_id = $_GET['id'] ?? null;

if (!$observation_id) {
    header("Location: observations.php");
    exit();
}

/* 2. Récupérer les informations du médecin connecté (nom, prénom et spécialité) pour l'en-tête */
$sql_medecin = "SELECT nom, prenom, specialite FROM medecins WHERE id = ?";
$stmt_m = $conn->prepare($sql_medecin);
$stmt_m->bind_param("i", $medecin_id);
$stmt_m->execute();
$medecin = $stmt_m->get_result()->fetch_assoc();

$nom_medecin = $medecin['nom'] ?? '';
$prenom_medecin = $medecin['prenom'] ?? '';
$specialite_medecin = $medecin['specialite'] ?? 'Médecin généraliste';

/* 3. Récupérer l'observation à modifier (en s'assurant qu'elle appartient à un patient du médecin) */
$sql = "SELECT o.* FROM observations o 
        JOIN patients p ON o.patient_id = p.id 
        WHERE o.id = ? AND p.medecin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $observation_id, $medecin_id);
$stmt->execute();
$observation = $stmt->get_result()->fetch_assoc();

if (!$observation) {
    echo "Observation introuvable ou accès refusé.";
    exit();
}

/* 4. Récupérer la liste des patients du médecin pour le formulaire */
$sql_patients = "SELECT id, nom, prenom, numero_dossier FROM patients WHERE medecin_id = ?";
$stmt_p = $conn->prepare($sql_patients);
$stmt_p->bind_param("i", $medecin_id);
$stmt_p->execute();
$patients = $stmt_p->get_result();

$message = "";

/* 5. Traiter la modification lors de la soumission du formulaire */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $date_observation = $_POST['date_observation'] ?? '';
    $texte_observation = $_POST['observation'] ?? '';

    if (!empty($patient_id) && !empty($date_observation) && !empty($texte_observation)) {
        $sql_update = "UPDATE observations SET patient_id = ?, date_observation = ?, observation = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("issi", $patient_id, $date_observation, $texte_observation, $observation_id);
        
        if ($stmt_update->execute()) {
            header("Location: observations.php");
            exit();
        } else {
            $message = "Erreur lors de la modification de l'observation.";
        }
    } else {
        $message = "Veuillez remplir tous les champs obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAssist - Modifier une observation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        /* Style de l'encadrement du médecin connecté */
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
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="logo">MedAssist</div>
    <nav>
        <a href="dashboard.php" class="menu"><i class="fa-solid fa-house"></i><span>Tableau de bord</span></a>
        <a href="patients.php" class="menu"><i class="fa-solid fa-users"></i><span>Patients</span></a>
        <a href="ajouter_patient.php" class="menu"><i class="fa-solid fa-user-plus"></i><span>Ajouter un patient</span></a>
        <a href="rendez_vous.php" class="menu"><i class="fa-solid fa-calendar-days"></i><span>Rendez-vous</span></a>
        <a href="observations.php" class="menu active"><i class="fa-solid fa-notes-medical"></i><span>Observations</span></a>
        <a href="suivi_medical.php" class="menu"><i class="fa-solid fa-heart-pulse"></i><span>Suivi médical</span></a>
        <a href="analyse_ia.php" class="menu"><i class="fa-solid fa-robot"></i><span>Analyse IA</span></a>
        <a href="rechercher.php" class="menu"><i class="fa-solid fa-magnifying-glass"></i><span>Rechercher</span></a>
        <a href="logout.php" class="menu"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></a>
    </nav>
</aside>

<!-- CONTENU -->
<main class="content">

    <div class="top-bar">
        <div>
            <h1>Modifier l'observation</h1>
            <p>Mettez à jour les informations de l'observation</p>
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

    <div class="form-container" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <?php if (!empty($message)) { ?>
            <p style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($message) ?></p>
        <?php } ?>

        <form method="POST" action="">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Patient *</label>
                <select name="patient_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <?php while ($p = $patients->fetch_assoc()) { ?>
                        <option value="<?= $p['id'] ?>" <?= ($p['id'] == $observation['patient_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['prenom']) ?> <?= htmlspecialchars($p['nom']) ?> (Dossier : <?= htmlspecialchars($p['numero_dossier']) ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Date et heure *</label>
                <input type="datetime-local" name="date_observation" value="<?= date('Y-m-d\TH:i', strtotime($observation['date_observation'])) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Observation *</label>
                <textarea name="observation" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;"><?= htmlspecialchars($observation['observation']) ?></textarea>
            </div>

            <button type="submit" class="btn-ajouter" style="border: none; cursor: pointer; font-size: 15px;">
                <i class="fa-solid fa-check"></i> Enregistrer les modifications
            </button>
        </form>
    </div>

</main>

</body>
</html>