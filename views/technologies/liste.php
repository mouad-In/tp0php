<h2>Liste des Technologies</h2>

<a href="ajout_technologie.php">➕ Ajouter Technologie</a>

<table border="1">
<tr>
    <th>Nom</th>
    <th>Nb Projets</th>
    <th>Actions</th>
</tr>

<?php foreach ($technologies as $t): ?>
<tr>
    <td><?= $t['nom'] ?></td>
    <td><?= $t['nb_projets'] ?></td>
    <td>
        <a href="details_technologie.php?id=<?= $t['id'] ?>">Détails</a>
        <a href="modifier_technologie.php?id=<?= $t['id'] ?>">Modifier</a>
        <a href="supprimer_technologie.php?id=<?= $t['id'] ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
