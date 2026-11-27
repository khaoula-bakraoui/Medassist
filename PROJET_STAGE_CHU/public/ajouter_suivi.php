<?php
session_start();
require_once "connexion.php";

/* 1. Vérifier la connexion du médecin */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];

/* 2. Récupérer les informations du médecin connecté (nom, prénom et spécialité) */
$sql_medecin = "SELECT nom, prenom, specialite FROM medecins WHERE id = ?";
$stmt_m = $conn->prepare($sql_medecin);
$stmt_m->bind_param("i", $medecin_id);
$stmt_m->execute();
$medecin = $stmt_m->get_result()->fetch_assoc();

$nom_medecin = $medecin['nom'] ?? '';
$prenom_medecin = $medecin['prenom'] ?? '';
$specialite_medecin = $medecin['specialite'] ?? 'Médecin généraliste';

/* 3. Récupérer la liste des patients du médecin pour le formulaire */
$sql_patients = "SELECT id, nom, prenom, numero_dossier FROM patients WHERE medecin_id = ?";
$stmt_p = $conn->prepare($sql_patients);
$stmt_p->bind_param("i", $medecin_id);
$stmt_p->execute();
$patients = $stmt_p->get_result();

/* 4. Traiter l'ajout lors de la soumission du formulaire */
$erreur = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $date_suivi = $_POST['date_suivi'];
    $type_suivi = $_POST['type_suivi'];
    $resume_traitement = $_POST['resume_traitement'];
    $prochain_rendez_vous = !empty($_POST['prochain_rendez_vous']) ? $_POST['prochain_rendez_vous'] : NULL;

    $sql_insert = "INSERT INTO suivi_medical (patient_id, date_suivi, type_suivi, resume_traitement, observation, prochain_rendez_vous) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    
    if ($stmt_insert) {
        $stmt_insert->bind_param("isssss", $patient_id, $date_suivi, $type_suivi, $resume_traitement, $resume_traitement, $prochain_rendez_vous);
        if ($stmt_insert->execute()) {
            header("Location: suivi_medical.php");
            exit();
        } else {
            $erreur = "Erreur lors de l'enregistrement : " . $conn->error;
        }
    } else {
        $erreur = "Erreur de préparation SQL : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAssist - Ajouter un suivi médical</title>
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
        <a href="observations.php" class="menu"><i class="fa-solid fa-notes-medical"></i><span>Observations</span></a>
        <a href="suivi_medical.php" class="menu active"><i class="fa-solid fa-heart-pulse"></i><span>Suivi médical</span></a>
        <a href="analyse_ia.php" class="menu"><i class="fa-solid fa-robot"></i><span>Analyse IA</span></a>
        <a href="rechercher.php" class="menu"><i class="fa-solid fa-magnifying-glass"></i><span>Rechercher</span></a>
        <a href="logout.php" class="menu"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></a>
    </nav>
</aside>

<!-- CONTENU PRINCIPAL -->
<main class="content">

    <div class="top-bar">
        <div>
            <h1>Ajouter un suivi médical</h1>
            <p>Remplissez les informations pour enregistrer un nouveau suivi</p>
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

    <?php if (!empty($erreur)) { ?>
        <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $erreur ?></div>
    <?php } ?>

    <div class="form-container" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <form method="POST" action="" style="display: flex; flex-direction: column; gap: 15px;">
            
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Patient *</label>
                <select name="patient_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">-- Sélectionner un patient --</option>
                    <?php while ($p = $patients->fetch_assoc()) { ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['prenom']) ?> <?= htmlspecialchars($p['nom']) ?> (Dossier : <?= htmlspecialchars($p['numero_dossier']) ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Date et heure du suivi *</label>
                <input type="datetime-local" name="date_suivi" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Type de suivi *</label>
                <input type="text" name="type_suivi" placeholder="Ex: Consultation, Contrôle, Urgence..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Résumé / Traitement *</label>
                <textarea name="resume_traitement" rows="4" placeholder="Détails du suivi et traitement prescrit..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;"></textarea>
            </div>

            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Prochain rendez-vous (optionnel)</label>
                <input type="date" name="prochain_rendez_vous" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <button type="submit" class="btn-ajouter" style="border: none; cursor: pointer; font-size: 15px; width: 100%; padding: 12px; background: #2563eb; color: white; border-radius: 5px; font-weight: bold;">
                <i class="fa-solid fa-check"></i> Enregistrer le suivi
            </button>
        </form>
    </div>

</main>

</body>
</html>