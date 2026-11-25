<?php
require("./includes/db.php");
$pdo = getDbConnection();

// On affiche les 8 derniers films ajoutés (le plus grand id_film = le plus récent)
$films = $pdo->query("SELECT id_film, titre, prix, image FROM films ORDER BY id_film DESC LIMIT 8")->fetchAll();

$titre = "Accueil - IMDb & Co";
require("./includes/header.php");
?>

<section class="presentation">
    <h1>Bienvenue sur IMDb &amp; Co</h1>
    <p>Achetez vos films en ligne et découvrez notre catalogue d'action, drame et de Science Fiction.</p>
</section>

<section>
    <h2>Derniers ajouts</h2>

    <div class="films">
        <?php foreach ($films as $film): ?>
            <article class="film">
                <a href="movie.php?id=<?= $film['id_film'] ?>">
                    <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                    <h3><?= htmlspecialchars($film['titre']) ?></h3>
                </a>
                <p><?= number_format($film['prix'], 2, ',', ' ') ?> €</p>
                <form action="ajout_panier.php" method="post">
                    <input type="hidden" name="id_film" value="<?= $film['id_film'] ?>">
                    <button type="submit">Ajouter au panier</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require("./includes/footer.php"); ?>
