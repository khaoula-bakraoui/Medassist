<?php
session_start();
require_once "connexion.php";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom_utilisateur = trim($_POST["nom_utilisateur"]);
    $mot_de_passe = trim($_POST["mot_de_passe"]);

    $sql = "SELECT * FROM medecins
            WHERE nom_utilisateur='$nom_utilisateur'
            AND password='$mot_de_passe'";

    $resultat = mysqli_query($conn, $sql);

if (!$resultat) {
    die(mysqli_error($conn));
}


    if (mysqli_num_rows($resultat) == 1) {

        $medecin = mysqli_fetch_assoc($resultat);

      $_SESSION["medecin_id"] = $medecin["id"];
$_SESSION["medecin_nom"] = $medecin["nom"];
$_SESSION["medecin_prenom"] = $medecin["prenom"];
        header("Location: dashboard.php");
        exit();

    } else {

        echo "<script>
                alert('Nom d'utilisateur ou mot de passe incorrect.');
                window.location='login.php';
              </script>";
    }

} else {

    header("Location: login.php");
    exit();
}

?>