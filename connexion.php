<?php
require_once "connexion.inc.php";

$nom = isset($_POST["nom"]) ? trim($_POST["nom"]) : "";
$prenom = isset($_POST["prenom"]) ? trim($_POST["prenom"]) : "";
$datnais = isset($_POST["datnais"]) ? trim($_POST["datnais"]) : "";
$ville = isset($_POST["ville"]) ? trim($_POST["ville"]) : "";
$sexe = isset($_POST["sexe"]) ? trim($_POST["sexe"]) : "M";
$codfil = isset($_POST["codfil"]) ? trim($_POST["codfil"]) : "";

if ($nom === "" || $prenom === "" || $codfil === "") {
    echo "nom, prénom et filière sont obligatoires";
    exit;
}

$requete = "INSERT INTO candidat (nom, prenom, datnais, ville, sexe, codfil)
            VALUES (?, ?, ?, ?, ?, ?)";

$statement = mysqli_prepare($connexion, $requete);

if ($statement) {
    mysqli_stmt_bind_param($statement, "ssssss", $nom, $prenom, $datnais, $ville, $sexe, $codfil);
    $execution = mysqli_stmt_execute($statement);

    if ($execution) {
        echo "enregistrement du candidat effectue";
    } else {
        echo "Erreur lors de l'enregistrement";
    }

    mysqli_stmt_close($statement);
} else {
    echo "Erreur de preparation de la requete";
}

mysqli_close($connexion);
?>
