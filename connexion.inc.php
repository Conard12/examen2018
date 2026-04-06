<?php
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$basededonnees = "examen";

$connexion = mysqli_connect($serveur, $utilisateur, $motdepasse, $basededonnees);

if (!$connexion) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["codfil"]) && !isset($_POST["nom"])) {
    $codfil = trim($_POST["codfil"]);
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche des candidats</title>
</head>
<body>
    <form action="connexion.inc.php" method="post">
        <fieldset style="width: 700px;">
            <legend><strong>Rechercher les candidats d'une filière</strong></legend>

            <table>
                <tr>
                    <td><label for="codfil">Dans la filière :</label></td>
                    <td>
                        <select name="codfil" id="codfil">
                            <option value="">-- Choisir --</option>
                            <option value="SIL" <?php if ($codfil === "SIL") echo "selected"; ?>>SIL</option>
                            <option value="RIT" <?php if ($codfil === "RIT") echo "selected"; ?>>RIT</option>
                            <option value="AGRO" <?php if ($codfil === "AGRO") echo "selected"; ?>>AGRO</option>
                            <option value="AGE" <?php if ($codfil === "AGE") echo "selected"; ?>>AGE</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Envoyer</td>
                    <td><input type="submit" value="OK"></td>
                </tr>
            </table>
        </fieldset>
    </form>

    <?php if ($codfil === "") : ?>
        <p>Indiquez la filière svp</p>
    <?php else : ?>
        <h2>LISTE DES CANDIDATS</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>NOM</th>
                <th>PRENOM</th>
                <th>SEXE</th>
            </tr>
            <?php
            $requete = "SELECT nom, prenom, sexe FROM candidat WHERE codfil = ? ORDER BY nom, prenom";
            $statement = mysqli_prepare($connexion, $requete);

            if ($statement) {
                mysqli_stmt_bind_param($statement, "s", $codfil);
                mysqli_stmt_execute($statement);
                $resultat = mysqli_stmt_get_result($statement);

                while ($ligne = mysqli_fetch_assoc($resultat)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($ligne["nom"]) . "</td>";
                    echo "<td>" . htmlspecialchars($ligne["prenom"]) . "</td>";
                    echo "<td>" . htmlspecialchars($ligne["sexe"]) . "</td>";
                    echo "</tr>";
                }

                mysqli_stmt_close($statement);
            }
            ?>
        </table>
    <?php endif; ?>
</body>
</html>
<?php
    mysqli_close($connexion);
    exit;
}
?>
