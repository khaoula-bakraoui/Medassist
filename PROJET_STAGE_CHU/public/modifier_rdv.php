<?php
session_start();
require_once "connexion.php";

/* Vérifier que le médecin est connecté */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];
$rdv_id = $_GET['id'] ?? null;

if (!$rdv_id) {
    header("Location: rendez_vous.php");
    exit();
}

/* Récupérer le médecin connecté (nom, prénom et spécialité) pour l'en-tête */
$sql_medecin = "SELECT nom, prenom, specialite FROM medecins WHERE id = ?";
$stmt_medecin = $conn->prepare($sql_medecin);
$stmt_medecin->bind_param("i", $medecin_id);
$stmt_medecin->execute();
$result_medecin = $stmt_medecin->get_result();
$medecin = $result_medecin->fetch_assoc();
$nom_medecin = $medecin['nom'] ?? '';
$prenom_medecin = $medecin['prenom'] ?? '';
$specialite_medecin = $medecin['specialite'] ?? 'Médecin généraliste';

/* Récupérer le rendez-vous à modifier */
$sql_rdv = "SELECT * FROM rendez_vous WHERE id = ? AND medecin_id = ?";
$stmt_rdv = $conn->prepare($sql_rdv);
$stmt_rdv->bind_param("ii", $rdv_id, $medecin_id);
$stmt_rdv->execute();
$result_rdv = $stmt_rdv->get_result();

if ($result_rdv->num_rows === 0) {
    header("Location: rendez_vous.php");
    exit();
}
$rdv = $result_rdv->fetch_assoc();

/* Récupérer la liste des patients du médecin */
$sql_patients = "SELECT id, nom, prenom, numero_dossier FROM patients WHERE medecin_id = ? ORDER BY nom ASC";
$stmt_patients = $conn->prepare($sql_patients);
$stmt_patients->bind_param("i", $medecin_id);
$stmt_patients->execute();
$result_patients = $stmt_patients->get_result();

$message = "";

/* Traitement de la modification */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'] ?? '';
    $date_rdv = $_POST['date_rdv'] ?? '';
    $heure_rdv = $_POST['heure_rdv'] ?? '';
    $motif = $_POST['motif'] ?? '';
    $statut = $_POST['statut'] ?? 'En attente';

    if (!empty($patient_id) && !empty($date_rdv) && !empty($heure_rdv) && !empty($motif)) {
        $sql_update = "UPDATE rendez_vous SET patient_id = ?, date_rdv = ?, heure_rdv = ?, motif = ?, statut = ? WHERE id = ? AND medecin_id = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("issssii", $patient_id, $date_rdv, $heure_rdv, $motif, $statut, $rdv_id, $medecin_id);
        
        if ($stmt_update->execute()) {
            header("Location: rendez_vous.php");
            exit();
        } else {
            $message = "Erreur lors de la modification du rendez-vous.";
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
    <title>MedAssist - Modifier le rendez-vous</title>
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
        <a href="rendez_vous.php" class="menu active"><i class="fa-solid fa-calendar-days"></i><span>Rendez-vous</span></a>
        <a href="observations.php" class="menu"><i class="fa-solid fa-notes-medical"></i><span>Observations</span></a>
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
            <h1>Modifier le rendez-vous</h1>
            <p>Mettre à jour les informations de la consultation</p>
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
                    <option value="">Sélectionner un patient</option>
                    <?php while ($p = $result_patients->fetch_assoc()) { ?>
                        <option value="<?= $p['id'] ?>" <?= ($p['id'] == $rdv['patient_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['prenom']) ?> <?= htmlspecialchars($p['nom']) ?> (Dossier : <?= htmlspecialchars($p['numero_dossier']) ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Date du rendez-vous *</label>
                <input type="date" name="date_rdv" value="<?= htmlspecialchars($rdv['date_rdv']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Heure *</label>
                <input type="time" name="heure_rdv" value="<?= htmlspecialchars($rdv['heure_rdv']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Motif *</label>
                <textarea name="motif" rows="4" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;"><?= htmlspecialchars($rdv['motif']) ?></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Statut *</label>
                <select name="statut" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="En attente" <?= ($rdv['statut'] == 'En attente') ? 'selected' : '' ?>>En attente</option>
                    <option value="Confirmé" <?= ($rdv['statut'] == 'Confirmé') ? 'selected' : '' ?>>Confirmé</option>
                    <option value="Terminé" <?= ($rdv['statut'] == 'Terminé') ? 'selected' : '' ?>>Terminé</option>
                    <option value="Annulé" <?= ($rdv['statut'] == 'Annulé') ? 'selected' : '' ?>>Annulé</option>
                </select>
            </div>

            <button type="submit" class="btn-ajouter" style="border: none; cursor: pointer; font-size: 15px;">
                <i class="fa-solid fa-check"></i> Enregistrer les modifications
            </button>
        </form>
    </div>

</main>

</body>
</html>