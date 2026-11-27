<?php
session_start();
if(isset($_SESSION["medecin_id"])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
       <nav class="navbar">
    <div class="logo">MedAssist</div>
    <a href="#" class="about-link">À propos</a>
</nav>

<main class="hero">
    <div class="left">
        <h1>Votre assistant intelligent pour de meilleurs soins</h1>
        <p>Une plateforme moderne qui aide les médecins à gérer leurs patients...</p>
        
        <div class="login-card">
    <h3>Connexion au système</h3>

    <form action="verifier_login.php" method="POST">

        <input
            type="text"
            name="nom_utilisateur"
            placeholder="Nom d'utilisateur"
            required
        >

        <input
            type="password"
            name="mot_de_passe"
            placeholder="Mot de passe"
            required
        >

        <button type="submit" class="btn-login">
            Se connecter
        </button>

    </form>
</div>
    </div>
    <div class="right">
        <img src="images/docteur.jpeg" alt="Médecin">
    </div>
</main>

<section class="features">
    <div class="card">
        <div class="icon">📅</div>
        <h3>Gestion des rendez-vous</h3>
        <p>Organisez et gérez vos consultations facilement.</p>
    </div>
    <div class="card">
        <div class="icon">📁</div>
        <h3>Dossiers médicaux</h3>
        <p>Accédez rapidement aux informations de vos patients.</p>
    </div>
    <div class="card">
        <div class="icon">📈</div>
        <h3>Suivi et analyses</h3>
        <p>Suivez l'évolution de vos patients grâce à des tableaux de bord.</p>
    </div>
    <div class="card">
        <div class="icon">💬</div>
        <h3>Communication sécurisée</h3>
        <p>Échangez avec votre équipe en toute confidentialité.</p>
    </div>
</section>
        <footer>© 2026 MedAssist - Tous droits réservés.</footer>
    </div>
</body>
</html>