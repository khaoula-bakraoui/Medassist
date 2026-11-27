<?php
session_start();
require_once "connexion.php";

/* Vérifier que le médecin est connecté */
if (!isset($_SESSION['medecin_id'])) {
    header("Location: login.php");
    exit();
}

$medecin_id = $_SESSION['medecin_id'];

/* Récupérer le médecin connecté */
$sql = "SELECT nom, prenom, specialite
        FROM medecins
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $medecin_id);
$stmt->execute();

$result = $stmt->get_result();
$medecin = $result->fetch_assoc();

$nom = $medecin['nom'];
$prenom = $medecin['prenom'];
$specialite = $medecin['specialite'];

/*STATISTIQUES DU MÉDECIN CONNECTÉ */
$sql = "SELECT COUNT(*) AS total FROM patients WHERE medecin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $medecin_id);
$stmt->execute();
$patients = $stmt->get_result()->fetch_assoc()['total'];

$sql = "SELECT COUNT(*) AS total FROM rendez_vous WHERE medecin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $medecin_id);
$stmt->execute();
$rendezvous = $stmt->get_result()->fetch_assoc()['total'];

$sql = "SELECT COUNT(o.id) AS total FROM observations o JOIN patients p ON o.patient_id = p.id WHERE p.medecin_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $medecin_id);
$stmt->execute();
$observations = $stmt->get_result()->fetch_assoc()['total'];

$sql_suivi = "SELECT COUNT(s.id) AS total FROM suivi_medical s JOIN patients p ON s.patient_id = p.id WHERE p.medecin_id = ?";
$stmt = $conn->prepare($sql_suivi);
$stmt->bind_param("i", $medecin_id);
$stmt->execute();
$suivi = $stmt->get_result()->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MedAssist - Tableau de bord</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background: #eef2ff;
    color: #172554;
}

.dashboard {
    display: flex;
    width: 100%;
    min-height: 100vh;
}

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;
    width: 196px;
    height: 100vh;
    background: #1478f5;
    color: white;
    z-index: 9999;
}

.logo {
    width: 100%;
    padding-left: 32px;
    padding-top: 32px;
    margin-bottom: 45px;
    color: white;
    font-size: 27px;
    font-weight: bold;
}

.sidebar nav {
    display: flex;
    flex-direction: column;
    width: 100%;
    gap: 5px;
}

.menu {
    display: flex;
    align-items: center;
    width: 100%;
    height: 46px;
    padding-left: 18px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: background 0.2s ease;
}

.menu i {
    width: 25px;
    text-align: center;
    font-size: 16px;
}

.menu span {
    margin-left: 8px;
    white-space: nowrap;
}

.menu:hover, .menu.active {
    background: rgba(255,255,255,0.12);
}

.content {
    margin-left: 196px;
    width: calc(100% - 196px);
    min-height: 100vh;
    padding: 20px 26px 24px 24px;
}

.header {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 45px;
}

.welcome h1 {
    color: #172554;
    font-size: 34px;
    font-weight: 700;
    line-height: 1.15;
}

.welcome p {
    margin-top: 8px;
    color: #64748b;
    font-size: 15px;
}

.welcome small {
    display: block;
    margin-top: 8px;
    color: #94a3b8;
    font-size: 13px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 21px;
}

.search {
    width: 345px;
    height: 48px;
    background: white;
    border-radius: 25px;
    display: flex;
    align-items: center;
    padding: 0 16px;
    box-shadow: 0 5px 18px rgba(30,64,175,0.10);
    color: #94a3b8;
}

.search i {
    font-size: 15px;
}

.search input {
    width: 100%;
    height: 100%;
    border: none;
    outline: none;
    margin-left: 10px;
    background: transparent;
    color: #334155;
    font-size: 13px;
}

.circle {
    width: 48px;
    height: 48px;
    border: none;
    border-radius: 50%;
    background: white;
    color: #1769e8;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 17px;
    box-shadow: 0 5px 18px rgba(30,64,175,0.10);
    cursor: pointer;
}

.cards {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 30px;
}

.card {
    position: relative;
    height: 167px;
    background: white;
    border-radius: 15px;
    padding: 22px 10px 15px 10px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(15,23,42,0.08);
    overflow: hidden;
}

.card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
}

.card.blue::before { background: #2875e5; }
.card.green::before { background: #249565; }
.card.orange::before { background: #f5822a; }
.card.red::before { background: #d93655; }

.card-icon {
    height: 42px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 6px;
    font-size: 31px;
}

.card.blue .card-icon { color: #2875e5; }
.card.green .card-icon { color: #249565; }
.card.orange .card-icon { color: #f5822a; }
.card.red .card-icon { color: #d93655; }

.card h3 {
    color: #172554;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 3px;
}

.card strong {
    display: block;
    color: #111827;
    font-size: 20px;
    line-height: 22px;
    margin-bottom: 4px;
}

.card p {
    color: #9ca3af;
    font-size: 13px;
}

.actions {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
}

.action {
    position: relative;
    height: 134px;
    background: white;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(15,23,42,0.08);
    overflow: hidden;
    transition: transform 0.2s ease;
}

.action:hover {
    transform: translateY(-3px);
}

.action::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
}

.action div {
    margin-bottom: 12px;
    font-size: 29px;
    height: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.action span {
    color: #172554;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.25;
}

.blue-action::before { background: #2875e5; }
.blue-action div { color: #2875e5; }

.green-action::before { background: #249565; }
.green-action div { color: #249565; }

.orange-action::before { background: #f5822a; }
.orange-action div { color: #f5822a; }

.red-action::before { background: #d93655; }
.red-action div { color: #d93655; }

.purple-action { background: #713fc4; }
.purple-action::before { background: #713fc4; }
.purple-action div, .purple-action span { color: white; }
</style>
</head>
<body>

<div class="dashboard">

<aside class="sidebar">
    <div class="logo">MedAssist</div>
    <nav>
        <a href="dashboard.php" class="menu active"><i class="fa-solid fa-house"></i><span>Tableau de bord</span></a>
        <a href="patients.php" class="menu"><i class="fa-solid fa-users"></i><span>Patients</span></a>
        <a href="ajouter_patient.php" class="menu"><i class="fa-solid fa-user-plus"></i><span>Ajouter un patient</span></a>
        <a href="rendez_vous.php" class="menu"><i class="fa-solid fa-calendar-days"></i><span>Rendez-vous</span></a>
        <a href="observations.php" class="menu"><i class="fa-solid fa-notes-medical"></i><span>Observations</span></a>
        <a href="suivi_medical.php" class="menu"><i class="fa-solid fa-heart-pulse"></i><span>Suivi médical</span></a>
        <a href="analyse_ia.php" class="menu"><i class="fa-solid fa-robot"></i><span>Analyse IA</span></a>
        <a href="rechercher.php" class="menu"><i class="fa-solid fa-magnifying-glass"></i><span>Rechercher</span></a>
        <a href="logout.php" class="menu"><i class="fa-solid fa-right-from-bracket"></i><span>Déconnexion</span></a>
    </nav>
</aside>

<main class="content">

<header class="header">
    <div class="welcome">
        <h1>Bonjour Dr. <?= htmlspecialchars($nom) ?> <?= htmlspecialchars($prenom) ?> 👋</h1>
        <p>Bienvenue sur votre espace MedAssist</p>
        <small><?= date("d/m/Y") ?></small>
    </div>
    <div class="header-right">
        <div class="search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Rechercher un patient">
        </div>
        <button class="circle"><i class="fa-solid fa-bell"></i></button>
        <button class="circle"><i class="fa-solid fa-user-doctor"></i></button>
    </div>
</header>

<section class="cards">
    <div class="card blue">
        <div class="card-icon"><i class="fa-solid fa-users"></i></div>
        <h3>Patients</h3>
        <strong><?= $patients ?></strong>
        <p>Patients enregistrés</p>
    </div>
    <div class="card green">
        <div class="card-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <h3>Rendez-vous</h3>
        <strong><?= $rendezvous ?></strong>
        <p>Consultations prévues</p>
    </div>
    <div class="card orange">
        <div class="card-icon"><i class="fa-solid fa-notes-medical"></i></div>
        <h3>Observations</h3>
        <strong><?= $observations ?></strong>
        <p>Observations médicales</p>
    </div>
    <div class="card red">
        <div class="card-icon"><i class="fa-solid fa-heart-pulse"></i></div>
        <h3>Suivi médical</h3>
        <strong><?= $suivi ?></strong>
        <p>Dossiers de suivi</p>
    </div>
</section>

<section class="actions">
    <a href="ajouter_patient.php" class="action blue-action">
        <div><i class="fa-solid fa-user-plus"></i></div>
        <span>Ajouter un patient</span>
    </a>
    <a href="ajouter_rendez_vous.php" class="action green-action">
        <div><i class="fa-solid fa-calendar-plus"></i></div>
        <span>Nouveau<br>rendez-vous</span>
    </a>
    <a href="ajouter_observation.php" class="action orange-action">
        <div><i class="fa-solid fa-file-medical"></i></div>
        <span>Nouvelle<br>observation</span>
    </a>
    <a href="ajouter_suivi.php" class="action red-action">
        <div><i class="fa-solid fa-heart"></i></div>
        <span>Nouveau suivi</span>
    </a>
    <a href="analyse_ia.php" class="action purple-action">
        <div><i class="fa-solid fa-robot"></i></div>
        <span>Analyse IA</span>
    </a>
</section>

</main>
</div>

</body>
</html>