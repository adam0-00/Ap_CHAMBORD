<?php
require_once("header.html");
require_once("fonctions.php");

$lesContacts = getLesContacts();
?>

<div class="container my-5">

<h2>Administration des salariés</h2>

<a href="ajouterSalarie.php" class="btn btn-success mb-3">Ajouter un salarié</a>

<table class="table table-hover">

<tr>
<th>Nom</th>
<th>Prénom</th>
<th>Salaire</th>
<th>Service</th>
<th>Actions</th>
</tr>

<?php foreach ($lesContacts as $s): ?>

<tr>

<td><?= htmlspecialchars($s['nom']) ?></td>
<td><?= htmlspecialchars($s['prenom']) ?></td>
<td><?= htmlspecialchars($s['salaire']) ?></td>
<td><?= htmlspecialchars($s['service']) ?></td>

<td>

<a href="modifierSalarie.php?id=<?= $s['id'] ?>" class="btn btn-warning btn-sm">
Modifier
</a>

<a href="supprimerSalarie.php?id=<?= $s['id'] ?>" class="btn btn-danger btn-sm">
Supprimer
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

<?php
require_once("footer.html");
?>