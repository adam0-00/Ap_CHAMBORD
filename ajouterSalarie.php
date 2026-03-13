<?php require_once("header.html"); ?>

<div class="container my-5">

<h2>Ajouter un salarié</h2>

<form method="POST" action="traitementAjout.php">

<input type="text" name="nom" placeholder="Nom" required class="form-control mb-2">

<input type="text" name="prenom" placeholder="Prénom" required class="form-control mb-2">

<input type="date" name="date_naissance" class="form-control mb-2">

<input type="date" name="date_embauche" class="form-control mb-2">

<input type="number" name="salaire" placeholder="Salaire" class="form-control mb-2">

<input type="text" name="service" placeholder="Service" class="form-control mb-2">

<button type="submit" class="btn btn-success">Ajouter</button>

</form>

</div>

<?php require_once("footer.html"); ?>