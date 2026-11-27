<?php
session_start();
require_once "connexion.php";

/* 1. Vérifier la connexion du médecin */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: suivi_medical.php");
    exit();
}

/* 2. Récupérer les informations du médecin connecté (nom, prénom et spécialité) */
$sql_medecin = "SELECT nom, prenom, specialite FROM medecins WHERE id = ?";
$stmt_m = $conn->prepare($sql_medecin);
$stmt_m->bind_param("i", $medecin_id);
$stmt_m->execute();
$medecin = $stmt_m->get_result()->fetch_assoc();

$nom_medecin = $medecin['nom'] ?? '';
$prenom_medecin = $medecin['prenom'] ?? '';
$specialite_medecin = $medecin['specialite'] ?? 'Médecin généraliste';

/* 3. Récupérer le suivi à modifier */
$sql = "SELECT s.* FROM suivi_medical s JOIN patients p ON s.patient_id = p.id WHERE s.id = ? AND p.medecin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $medecin_id);
$stmt->execute();
$suivi = $stmt->get_result()->fetch_assoc();

if (!$suivi) {
    die("Suivi introuvable ou accès non autorisé.");
}

/* 4. Récupérer la liste des patients */
$sql_p = "SELECT id, nom, prenom, numero_dossier FROM patients WHERE medecin_id = ?";
$stmt_p = $conn->prepare($sql_p);
$stmt_p->bind_param("i", $medecin_id);
$stmt_p->execute();
$patients = $stmt_p->get_result();

/* 5. Traiter la modification */
$erreur = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $date_suivi = $_POST['date_suivi'];
    $type_suivi = $_POST['type_suivi'];
    $resume_traitement = $_POST['resume_traitement'];
    $prochain_rendez_vous = !empty($_POST['prochain_rendez_vous']) ? $_POST['prochain_rendez_vous'] : NULL;

    $sql_update = "UPDATE suivi_medical SET patient_id = ?, date_suivi = ?, type_suivi = ?, resume_traitement = ?, observation = ?, prochain_rendez_vous = ? WHERE id = ?";
    $stmt_up = $conn->prepare($sql_update);
    if ($stmt_up) {
        $stmt_up->bind_param("isssssi", $patient_id, $date_suivi, $type_suivi, $resume_traitement, $resume_traitement, $prochain_rendez_vous, $id);
        if ($stmt_up->execute()) {
            header("Location: suivi_medical.php");
            exit();
        } else {
            $erreur = "Erreur lors de la mise à jour : " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAssist - Modifier le suivi</title>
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
            <h1>Modifier le suivi médical</h1>
            <p>Mettez à jour les informations du suivi</p>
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
        <?php if (!empty($erreur)) { ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $erreur ?></div>
        <?php } ?>

        <form method="POST" action="">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Patient *</label>
                <select name="patient_id" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <?php while ($p = $patients->fetch_assoc()) { ?>
                        <option value="<?= $p['id'] ?>" <?= ($p['id'] == $suivi['patient_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['prenom']) ?> <?= htmlspecialchars($p['nom']) ?> (Dossier : <?= htmlspecialchars($p['numero_dossier']) ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Date et heure du suivi *</label>
                <input type="datetime-local" name="date_suivi" value="<?= !empty($suivi['date_suivi']) ? date('Y-m-d\TH:i', strtotime($suivi['date_suivi'])) : '' ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Type de suivi *</label>
                <input type="text" name="type_suivi" value="<?= htmlspecialchars($suivi['type_suivi'] ?? '') ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Résumé / Traitement *</label>
                <textarea name="resume_traitement" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;"><?= htmlspecialchars($suivi['resume_traitement'] ?? $suivi['observation'] ?? '') ?></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Prochain rendez-vous</label>
                <input type="date" name="prochain_rendez_vous" value="<?= htmlspecialchars($suivi['prochain_rendez_vous'] ?? '') ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <button type="submit" class="btn-ajouter" style="border: none; cursor: pointer; font-size: 15px; width: 100%; padding: 12px; background: #2563eb; color: white; border-radius: 5px; font-weight: bold;">
                <i class="fa-solid fa-check"></i> Mettre à jour le suivi
            </button>
        </form>
    </div>

</main>

</body>
</html>