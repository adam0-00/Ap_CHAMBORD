<?php

require_once("connexion.php");

$id = $_POST['id'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];

$sql = "UPDATE salaries SET nom=?, prenom=? WHERE id=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$nom,$prenom,$id]);

header("Location: adminSalaries.php");
exit();

?>