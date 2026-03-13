<?php

require_once("connexion.php");

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$date_naissance = $_POST['date_naissance'];
$date_embauche = $_POST['date_embauche'];
$salaire = $_POST['salaire'];
$service = $_POST['service'];

$sql = "INSERT INTO salaries(nom,prenom,date_naissance,date_embauche,salaire,service)
VALUES(?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->execute([$nom,$prenom,$date_naissance,$date_embauche,$salaire,$service]);

header("Location: adminSalaries.php");
exit();

?>