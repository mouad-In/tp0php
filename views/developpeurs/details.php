<h2><?= $data['developpeur']['nom'] ?></h2>
<p>Spécialité: <?= $data['developpeur']['specialite'] ?></p>

<h3>Projets affectés</h3>
<ul>
<?php foreach ($data['projets'] as $p): ?>
    <li>
        <?= $p['titre'] ?> |
        <?= $p['statut'] ?> |
        <?= $p['role'] ?> |
        <?= $p['date_affectation'] ?>
    </li>
<?php endforeach; ?>
</ul>

<a href="liste_developpeurs.php">Retour</a>
