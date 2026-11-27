<?php
session_start();
require_once "connexion.php";

/* Vérifier que le médecin est connecté */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];

/* Récupérer le médecin connecté (nom, prénom et spécialité) */
$sql_medecin = "SELECT nom, prenom, specialite FROM medecins WHERE id = ?";
$stmt_medecin = $conn->prepare($sql_medecin);
$stmt_medecin->bind_param("i", $medecin_id);
$stmt_medecin->execute();
$result_medecin = $stmt_medecin->get_result();
$medecin = $result_medecin->fetch_assoc();
$nom_medecin = $medecin['nom'] ?? '';
$prenom_medecin = $medecin['prenom'] ?? '';
$specialite_medecin = $medecin['specialite'] ?? 'Médecin généraliste';

/* Récupérer la liste des rendez-vous du médecin */
$sql_rdv = "SELECT r.*, p.nom AS patient_nom, p.prenom AS patient_prenom, p.numero_dossier 
            FROM rendez_vous r 
            JOIN patients p ON r.patient_id = p.id 
            WHERE r.medecin_id = ? 
            ORDER BY r.date_rdv ASC, r.heure_rdv ASC";
$stmt_rdv = $conn->prepare($sql_rdv);
$stmt_rdv->bind_param("i", $medecin_id);
$stmt_rdv->execute();
$result_rdv = $stmt_rdv->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAssist - Rendez-vous</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        /* Style de l'encadrement du médecin connecté identique aux autres pages */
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
            <h1>Rendez-vous</h1>
            <p>Gérez les rendez-vous de vos patients</p>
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

    <!-- FILTRES ET BOUTON AJOUT -->
    <div class="filter-container">
        <div class="search-box">
            <input type="text" placeholder="Nom du patient ou motif...">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <div class="date-box">
            <input type="date">
        </div>
        <div class="status-box">
            <select>
                <option value="">Tous les statuts</option>
                <option value="confirme">Confirmé</option>
                <option value="en_attente">En attente</option>
                <option value="termine">Terminé</option>
            </select>
        </div>
        <a href="ajouter_rendez_vous.php" class="btn-ajouter">
            <i class="fa-solid fa-plus"></i> Ajouter un rendez-vous
        </a>
    </div>

    <!-- TABLEAU DES RENDEZ-VOUS -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Motif</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_rdv && $result_rdv->num_rows > 0) { ?>
                    <?php while ($rdv = $result_rdv->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($rdv['patient_prenom']) ?> <?= htmlspecialchars($rdv['patient_nom']) ?></strong><br>
                                <small>Dossier : <?= htmlspecialchars($rdv['numero_dossier']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($rdv['date_rdv']) ?></td>
                            <td><?= htmlspecialchars($rdv['heure_rdv']) ?></td>
                            <td><?= htmlspecialchars($rdv['motif']) ?></td>
                            <td>
                                <span class="badge status-<?= strtolower($rdv['statut']) ?>">
                                    <?= htmlspecialchars($rdv['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="modifier_rdv.php?id=<?= $rdv['id'] ?>" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                                <a href="supprimer_rdv.php?id=<?= $rdv['id'] ?>" title="Supprimer" onclick="return confirm('Voulez-vous vraiment supprimer ce rendez-vous ?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">Aucun rendez-vous trouvé.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</main>

</body>
</html>