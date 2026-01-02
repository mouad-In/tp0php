<h2>Liste des développeurs</h2>

<form method="GET">
    <input type="text" name="nom" placeholder="Nom développeur">
    <select name="projet">
        <option value="">-- Projet --</option>
        <!-- Remplir dynamiquement plus tard -->
    </select>
    <button>Filtrer</button>
</form>

<table border="1">
<tr>
    <th>Nom</th>
    <th>Spécialité</th>
    <th>Nb Projets</th>
    <th>Actions</th>
</tr>

<?php foreach ($developpeurs as $d): ?>
<tr>
    <td><?= $d['nom'] ?></td>
    <td><?= $d['specialite'] ?></td>
    <td><?= $d['nb_projets'] ?></td>
    <td>
        <a href="details_developpeur.php?id=<?= $d['id'] ?>">Détails</a>
        <a href="modifier_developpeur.php?id=<?= $d['id'] ?>">Modifier</a>
        <a href="supprimer_developpeur.php?id=<?= $d['id'] ?>"
           onclick="return confirm('Supprimer ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
