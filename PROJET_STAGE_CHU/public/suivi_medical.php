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

/* 3. Récupérer les suivis médicaux des patients de ce médecin */
$sql = "SELECT s.*, p.nom, p.prenom, p.numero_dossier 
        FROM suivi_medical s 
        JOIN patients p ON s.patient_id = p.id 
        WHERE p.medecin_id = ? 
        ORDER BY s.date_suivi DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $medecin_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAssist - Suivi médical</title>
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
            <h1>Suivi médical</h1>
            <p>Consultez et gérez le suivi médical de vos patients</p>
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

    <!-- Barre de recherche et bouton d'ajout -->
    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
        <input type="text" placeholder="Rechercher un suivi..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        <a href="ajouter_suivi.php" style="text-decoration: none; padding: 10px 15px; background: #2563eb; color: white; border-radius: 5px; font-weight: 500;">
            <i class="fa-solid fa-plus"></i> Ajouter un suivi médical
        </a>
    </div>

    <!-- Tableau de suivi -->
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Patient</th>
                <th>Type de suivi</th>
                <th>Résumé / Traitement</th>
                <th>Prochain rendez-vous</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['date_suivi'] ?? '') ?></td>
                <td>
                    <strong><?= htmlspecialchars($row['prenom']) ?> <?= htmlspecialchars($row['nom']) ?></strong><br>
                    <small style="color: #777;">Dossier : <?= htmlspecialchars($row['numero_dossier']) ?></small>
                </td>
                <td>
                    <span style="background: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                        <?= htmlspecialchars($row['type_suivi'] ?? 'Consultation') ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($row['resume_traitement'] ?? $row['resume'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['prochain_rendez_vous'] ?? '-') ?></td>
                <td>
                    <a href="modifier_suivi.php?id=<?= $row['id'] ?>" style="color: #10b981; margin-right: 8px;" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                    <a href="supprimer_suivi.php?id=<?= $row['id'] ?>" style="color: #ef4444;" title="Supprimer" onclick="return confirm('Voulez-vous supprimer ce suivi ?');"><i class="fa-solid fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

</main>

</body>
</html>