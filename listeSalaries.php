<?php
require_once('header.html');
require_once('fonctions.php');
$nb = getNbSalaries();
$moyenne = getSalaireMoyen();
$minmax = getSalaireMinMax();
$services = getNbParService();

$lesContacts = getLesContacts();
?>

<div class="container my-5">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>id</th>
                <th>nom</th>
                <th>prenom</th>
                <th>date-naissance</th>
                <th>date-embauche</th>
                <th>salaire</th>
                <th>service</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lesContacts as $leContact): ?>
                <tr>
                    <td><?= htmlspecialchars($leContact['id']); ?></td>
                    <td><?= htmlspecialchars($leContact['nom']); ?></td>
                    <td><?= htmlspecialchars($leContact['prenom']); ?></td>
                    <td><?= htmlspecialchars($leContact['date_naissance']); ?></td>
                    <td><?= htmlspecialchars($leContact['date_embauche']); ?></td>
                    <td><?= htmlspecialchars($leContact['salaire']); ?></td>
                    <td><?= htmlspecialchars($leContact['service']); ?></td>
                </tr>
            <?php endforeach; ?>
            <h3>Statistiques</h3>

<p>Nombre de salariés : <?= $nb ?></p>

<p>Salaire moyen : <?= round($moyenne,2) ?> €</p>

<p>Salaire minimum : <?= $minmax['minSalaire'] ?> €</p>

<p>Salaire maximum : <?= $minmax['maxSalaire'] ?> €</p>

<h4>Nombre de salariés par service</h4>

<ul>
<?php foreach($services as $s): ?>
<li><?= $s['service'] ?> : <?= $s['nb'] ?></li>
<?php endforeach; ?>
</ul>
        </tbody>
    </table>
</div>

<?php
require_once('footer.html');
?>
