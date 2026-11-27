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

$erreur = "";
$succes = "";

/* 2. Traitement de l'ajout du patient */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_dossier = trim($_POST['numero_dossier']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    $groupe_sanguin = $_POST['groupe_sanguin'];
    $allergies = trim($_POST['allergies']);
    $antecedents = trim($_POST['antecedents']);

    if (!empty($nom) && !empty($prenom) && !empty($numero_dossier)) {
        $sql = "INSERT INTO patients (medecin_id, numero_dossier, nom, prenom, date_naissance, sexe, telephone, email, adresse, groupe_sanguin, allergies, antecedents) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("isssssssssss", $medecin_id, $numero_dossier, $nom, $prenom, $date_naissance, $sexe, $telephone, $email, $adresse, $groupe_sanguin, $allergies, $antecedents);
            if ($stmt->execute()) {
                $succes = "Patient ajouté avec succès !";
            } else {
                $erreur = "Erreur lors de l'enregistrement : " . $conn->error;
            }
        }
    } else {
        $erreur = "Veuillez remplir les champs obligatoires.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MedAssist - Ajouter un patient</title>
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

<!-- SIDEBAR (Barre latérale bleue) -->
<aside class="sidebar">
    <div class="logo">MedAssist</div>
    <nav>
        <a href="dashboard.php" class="menu"><i class="fa-solid fa-house"></i><span>Tableau de bord</span></a>
        <a href="patients.php" class="menu"><i class="fa-solid fa-users"></i><span>Patients</span></a>
        <a href="ajouter_patient.php" class="menu active"><i class="fa-solid fa-user-plus"></i><span>Ajouter un patient</span></a>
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
            <h1>Ajouter un patient</h1>
            <p>Remplissez les informations du patient pour l'enregistrer dans le système</p>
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
    <?php if (!empty($succes)) { ?>
        <div style="background: #d1fae5; color: #065f46; padding: 10px; border-radius: 5px; margin-bottom: 15px;"><?= $succes ?></div>
    <?php } ?>

    <form method="POST" style="display: flex; flex-direction: column; gap: 15px; max-width: 700px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="color: #1e293b; margin-bottom: 5px;"><i class="fa-solid fa-user" style="color: #2563eb;"></i> Informations personnelles</h3>
        
        <label>N° Dossier *</label>
        <input type="text" name="numero_dossier" placeholder="Ex : CHU-2026-032" required>

        <label>Nom *</label>
        <input type="text" name="nom" placeholder="Nom du patient" required>

        <label>Prénom *</label>
        <input type="text" name="prenom" placeholder="Prénom du patient" required>

        <label>Date de naissance *</label>
        <input type="date" name="date_naissance" required>

        <label>Sexe *</label>
        <select name="sexe" required>
            <option value="">Sélectionner le sexe</option>
            <option value="M">Masculin</option>
            <option value="F">Féminin</option>
        </select>

        <label>Téléphone</label>
        <input type="text" name="telephone" placeholder="Ex : 06 12 34 56 78">

        <label>Email</label>
        <input type="text" name="email" placeholder="patient@email.com">

        <label>Adresse</label>
        <input type="text" name="adresse" placeholder="Adresse complète du patient">

        <label>Groupe sanguin</label>
        <select name="groupe_sanguin">
            <option value="">Sélectionner le groupe</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>

        <label>Allergies</label>
        <input type="text" name="allergies" placeholder="Allergies connues (si existant)">

        <label>Antécédents médicaux</label>
        <input type="text" name="antecedents" placeholder="Antécédents médicaux (si existant)">

        <div style="display: flex; gap: 10px; margin-top: 10px;">
            <a href="patients.php" style="background: #94a3b8; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; text-align: center;">Annuler</a>
            <button type="submit" style="background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: 500; flex: 1;">Enregistrer le patient</button>
        </div>
    </form>
</main>

</body>
</html>