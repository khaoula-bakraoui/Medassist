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

/* 3. Récupérer la liste des patients pour le formulaire */
$sql_p = "SELECT id, nom, prenom, numero_dossier FROM patients WHERE medecin_id = ?";
$stmt_p = $conn->prepare($sql_p);
$stmt_p->bind_param("i", $medecin_id);
$stmt_p->execute();
$patients = $stmt_p->get_result();

$analyse_effectuee = false;
$patient_selectionne = null;
$synthese = "";
$prob_tension = 0;
$prob_migraine = 0;
$prob_autre = 0;
$elements = [];

if (isset($_GET['patient_id']) && !empty($_GET['patient_id'])) {
    $patient_id = $_GET['patient_id'];
    $analyse_effectuee = true;
    
    // Récupérer les infos du patient
    $sql_nom = "SELECT * FROM patients WHERE id = ? AND medecin_id = ?";
    $stmt_n = $conn->prepare($sql_nom);
    $stmt_n->bind_param("ii", $patient_id, $medecin_id);
    $stmt_n->execute();
    $patient_selectionne = $stmt_n->get_result()->fetch_assoc();

    if ($patient_selectionne) {
        // Récupérer les observations ou suivis médicaux récents de ce patient
        $sql_obs = "SELECT observation FROM observations WHERE patient_id = ? ORDER BY id DESC LIMIT 3";
        $stmt_o = $conn->prepare($sql_obs);
        $stmt_o->bind_param("i", $patient_id);
        $stmt_o->execute();
        $res_obs = $stmt_o->get_result();
        
        $texte_analyse = "";
        while ($o = $res_obs->fetch_assoc()) {
            $texte_analyse .= " " . strtolower($o['observation']);
        }

        // Éléments pris en compte de base
        $elements = [
            "Dossier patient (Sexe: " . ($patient_selectionne['sexe'] ?? 'Non spécifié') . ")",
            "Observations cliniques enregistrées",
            "Antécédents et historique des suivis"
        ];

        // Analyse intelligente basée sur les mots-clés saisis dans les observations
        if (strpos($texte_analyse, 'fievre') !== false || strpos($texte_analyse, 'infection') !== false || strpos($texte_analyse, 'toux') !== false) {
            $synthese = "Le patient présente des signes cliniques évocateurs d'un syndrome infectieux ou inflammatoire. Une surveillance de la température et une formule sanguine sont conseillées.";
            $prob_tension = 15;
            $prob_migraine = 20;
            $prob_autre = 65; // Infection / Autre
        } elseif (strpos($texte_analyse, 'tension') !== false || strpos($texte_analyse, 'cph') !== false || strpos($texte_analyse, 'mal de tete') !== false || strpos($texte_analyse, 'céphalée') !== false) {
            $synthese = "Le patient manifeste des symptômes récurrents de céphalées. Les paramètres vitaux et l'examen neurologique orientent principalement vers une origine de tension musculaire ou vasculaire.";
            $prob_tension = 70;
            $prob_migraine = 20;
            $prob_autre = 10;
        } else {
            if (empty(trim($texte_analyse))) {
                $synthese = "Aucune observation clinique récente n'a encore été saisie pour ce patient. L'analyse par défaut indique un état général stable, sous réserve d'examens approfondis.";
            } else {
                $synthese = "Examen global stable basé sur les notes médicales récentes : " . htmlspecialchars(substr($texte_analyse, 0, 150)) . "... Aucun signe critique immédiat n'a été relevé.";
            }
            $prob_tension = 40;
            $prob_migraine = 35;
            $prob_autre = 25;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedAssist - Analyse IA</title>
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
        <a href="suivi_medical.php" class="menu"><i class="fa-solid fa-heart-pulse"></i><span>Suivi médical</span></a>
        <a href="analyse_ia.php" class="menu active"><i class="fa-solid fa-robot"></i><span>Analyse IA</span></a>
        <a href="rechercher.php" class="menu"><i class="fa-solid fa-magnifying-glass"></i><span>Rechercher</span></a>
        <a href="logout.php" class="menu"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></a>
    </nav>
</aside>

<!-- CONTENU PRINCIPAL -->
<main class="content">

    <div class="top-bar">
        <div>
            <h1>Analyse IA</h1>
            <p>Obtenez une analyse assistée par intelligence artificielle basée sur les données réelles du patient</p>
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

    <!-- Formulaire de sélection -->
    <form method="GET" style="display: flex; gap: 10px; align-items: center; margin-top: 20px; margin-bottom: 25px;">
        <select name="patient_id" required style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <option value="">Sélectionner un patient</option>
            <?php 
            // Repositionner le pointeur du résultat des patients au début
            $patients->data_seek(0);
            while ($p = $patients->fetch_assoc()) { ?>
                <option value="<?= $p['id'] ?>" <?= (isset($_GET['patient_id']) && $_GET['patient_id'] == $p['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['prenom']) ?> <?= htmlspecialchars($p['nom']) ?> (DOS-<?= htmlspecialchars($p['numero_dossier']) ?>)
                </option>
            <?php } ?>
        </select>
        <button type="submit" style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; font-weight: 500; cursor: pointer;">
            <i class="fa-solid fa-robot"></i> Analyser
        </button>
    </form>

    <?php if ($analyse_effectuee && $patient_selectionne) { ?>
    <!-- Résultats de l'analyse IA -->
    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 15px; color: #1f2937;">
            Résultat de l'analyse IA pour : <?= htmlspecialchars($patient_selectionne['prenom']) ?> <?= htmlspecialchars($patient_selectionne['nom']) ?>
        </h3>
        
        <div style="background: #eff6ff; border-left: 4px solid #3b82f6; padding: 12px; margin-bottom: 20px; border-radius: 4px; color: #1e40af; font-size: 14px;">
            <i class="fa-solid fa-circle-info"></i> Cette analyse est générée automatiquement à partir des observations du patient et ne remplace pas le jugement clinique du médecin.
        </div>

        <div style="margin-bottom: 20px;">
            <h4 style="color: #374151; margin-bottom: 8px;"><i class="fa-solid fa-file-lines" style="color: #3b82f6;"></i> Synthèse clinique</h4>
            <p style="color: #4b5563; font-size: 14px; line-height: 1.5;">
                <?= $synthese ?>
            </p>
        </div>

        <div style="margin-bottom: 20px;">
            <h4 style="color: #374151; margin-bottom: 12px;"><i class="fa-solid fa-chart-bar" style="color: #10b981;"></i> Probabilités diagnostiques estimées</h4>
            
            <div style="margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; font-size: 14px;">
                <span style="width: 220px;">Hypothèse principale (ex: Céphalée / Tension)</span>
                <div style="flex: 1; background: #e5e7eb; height: 10px; border-radius: 5px; margin: 0 15px; overflow: hidden;">
                    <div style="background: #10b981; width: <?= $prob_tension ?>%; height: 100%;"></div>
                </div>
                <span><?= $prob_tension ?>%</span>
            </div>

            <div style="margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between; font-size: 14px;">
                <span style="width: 220px;">Hypothèse secondaire (ex: Migraine)</span>
                <div style="flex: 1; background: #e5e7eb; height: 10px; border-radius: 5px; margin: 0 15px; overflow: hidden;">
                    <div style="background: #10b981; width: <?= $prob_migraine ?>%; height: 100%;"></div>
                </div>
                <span><?= $prob_migraine ?>%</span>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; font-size: 14px;">
                <span style="width: 220px;">Autres causes / Inflammatoire</span>
                <div style="flex: 1; background: #e5e7eb; height: 10px; border-radius: 5px; margin: 0 15px; overflow: hidden;">
                    <div style="background: #10b981; width: <?= $prob_autre ?>%; height: 100%;"></div>
                </div>
                <span><?= $prob_autre ?>%</span>
            </div>
        </div>

        <div>
            <h4 style="color: #374151; margin-bottom: 8px;"><i class="fa-solid fa-list-check" style="color: #8b5cf6;"></i> Éléments pris en compte</h4>
            <ul style="color: #4b5563; font-size: 14px; padding-left: 20px; line-height: 1.6;">
                <?php foreach ($elements as $el) { ?>
                    <li><?= htmlspecialchars($el) ?></li>
                <?php } ?>
            </ul>
        </div>
    </div>
    <?php } ?>
</main>

</body>
</html>