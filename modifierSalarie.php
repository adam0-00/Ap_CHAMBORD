<?php
require_once("connexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM salaries WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

$salarie = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="POST" action="updateSalarie.php">

<input type="hidden" name="id" value="<?= $salarie['id'] ?>">

<input type="text" name="nom" value="<?= $salarie['nom'] ?>">

<input type="text" name="prenom" value="<?= $salarie['prenom'] ?>">

<button type="submit">Modifier</button>

</form>