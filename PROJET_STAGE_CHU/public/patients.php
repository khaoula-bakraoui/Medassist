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
$stmt_med->bind_param("i", $medecin_id);
$stmt_med->execute();
$medecin_info = $stmt_med->get_result()->fetch_assoc();

$nom_medecin = $medecin_info['nom'] ?? '';
$prenom_medecin = $medecin_info['prenom'] ?? '';
$specialite_medecin = $medecin_info['specialite'] ?? 'Médecin généraliste';

$recherche = $_GET['q'] ?? '';

/* 2. Récupérer la liste des patients */
if (!empty($recherche)) {
    $sql = "SELECT * FROM patients WHERE medecin_id = ? AND (nom LIKE ? OR prenom LIKE ? OR numero_dossier LIKE ?)";
    $stmt = $conn->prepare($sql);
    $searchTerm = "%" . $recherche . "%";
    $stmt->bind_param("isss", $medecin_id, $searchTerm, $searchTerm, $searchTerm);
} else {
    $sql = "SELECT * FROM patients WHERE medecin_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $medecin_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MedAssist - Mes patients</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .top-bar-recherche {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .search-box-inline {
            display: flex;
            gap: 10px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        .btn-voir {
            background-color: #10b981;
            color: white;
            padding: 6px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background 0.2s;
        }
        .btn-voir:hover {
            background-color: #059669;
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
        .doctor-info .doc-speciality {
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
    <div class="top-bar-recherche">
        <div>
            <h1>Mes patients</h1>
            <p>Consultez et gérez la liste de vos patients</p>
        </div>
        
        <!-- Encadrement du médecin connecté positionné à droite dans le header -->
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

    <!-- Formulaire de recherche rapide intégré -->
    <form method="GET" class="search-box-inline">
        <input type="text" name="q" value="<?= htmlspecialchars($recherche) ?>" placeholder="Nom complet ou numéro de dossier..." style="flex: 1; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 6px;">
        <button type="submit" style="background: #2563eb; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500;">
            <i class="fa-solid fa-magnifying-glass"></i> Rechercher
        </button>
    </form>

    <!-- Tableau des patients -->
    <table>
        <thead>
            <tr>
                <th>N° Dossier</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Sexe</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0) { ?>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['numero_dossier']) ?></td>
                    <td><?= htmlspecialchars($row['nom']) ?></td>
                    <td><?= htmlspecialchars($row['prenom']) ?></td>
                    <td><?= htmlspecialchars($row['sexe'] ?? '-') ?></td>
                    <td>
                        <a href="voir_patient.php?id=<?= $row['id'] ?>" class="btn-voir">
                            <i class="fa-solid fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 20px;">Aucun patient trouvé.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>

</body>
</html>