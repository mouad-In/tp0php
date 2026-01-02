<form method="POST" enctype="multipart/form-data">
    <h2><?= isset($dev) ? 'Modifier' : 'Ajouter' ?> Développeur</h2>

    <input type="text" name="nom"
           value="<?= $dev['nom'] ?? '' ?>"
           placeholder="Nom" required><br><br>

    <input type="email" name="email"
           value="<?= $dev['email'] ?? '' ?>"
           placeholder="Email" required><br><br>

    <?php if (!isset($dev)): ?>
        <input type="password" name="mot_de_passe"
               placeholder="Mot de passe" required><br><br>
    <?php endif; ?>

    <input type="text" name="specialite"
           value="<?= $dev['specialite'] ?? '' ?>"
           placeholder="Spécialité"><br><br>

    <input type="file" name="image"><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="liste_developpeurs.php">Retour</a>
