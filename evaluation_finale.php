<?php
$annuaire = ["Toji"];
$annuaire[] = "Hakari";
$annuaire[] = "gojo";

$motDePasseAdmin = "Tyrolium2026";
$ageMinimum = 18;

function affichageBadge($nom, $statut)
{
echo "badge généré" . " ". $nom . " - Statut : " . $statut . "<br>";

}

if (isset($_POST['nom'])) {

    $age = $_POST['age'];
    $code = $_POST['code'];
    $prenom = $_POST['nom'];
    $statut = $_POST['statut'];


if ($age >= $ageMinimum && $code == $motDePasseAdmin){

    $annuaire[] = $prenom;
    echo "Bienvenue, $prenom a été ajouté";
}
elseif ($age < $ageMinimum || $statut == "Stagiaire"){

    echo "Erreur : Accès non autorisé pour ce profil.";

}
else {

echo "Erreur : Mot de passe administrateur incorrect.";
}
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tp seul</title>
</head>
<body>

<form method="POST" action="evaluation_finale.php">

    <input type="text" name="nom" placeholder="votre nom">
    <input type="number" name="age" placeholder="votre age">
    <input type="password" name="code" placeholder="votre mot de passe">
    <select name="statut">
        <option value="Stagiaire">Stagiaire</option>
        <option value="Employé">Employé</option>
    </select>
    <button type="submit">Ajouter au répertoire</button>
</form>


<h3>Annuaire de l'entreprise</h3> <?php

foreach ($annuaire as $prenom) {

    affichageBadge($prenom, "Employé");
}

for ($i = 0; $i < 3; $i++) {

    echo "Emplacement bureau vide disponible<br>";

}

$chargement = 0;

while ($chargement < 2 ) {

    echo "Synchronisation de la base de données...<br>";
    $chargement++;
}?>
</body>
</html>