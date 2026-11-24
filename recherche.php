<?php
require("./includes/db.php");
$pdo = getDbConnection();

// Le texte tapé dans la barre de recherche
$recherche = "";
if (isset($_GET['q'])) {
    $recherche = trim($_GET['q']);
}

// On cherche dans le titre ou le nom du réalisateur
$films = [];
if ($recherche != "") {
    $requete = $pdo->prepare("SELECT movies.id, movies.title, movies.price, movies.image, directors.name AS director
                              FROM movies
                              JOIN directors ON directors.id = movies.director_id
                              WHERE movies.title LIKE ? OR directors.name LIKE ?");
    $requete->execute(["%$recherche%", "%$recherche%"]);
    $films = $requete->fetchAll();
}

$titre = "Recherche - CinéVillage";
require("./includes/header.php");
?>

<section>
    <h1>Résultats pour : <?= htmlspecialchars($recherche) ?></h1>

    <?php if (count($films) == 0): ?>
        <p>Aucun film trouvé.</p>
    <?php endif; ?>

    <div class="films">
        <?php foreach ($films as $film): ?>
            <article class="film">
                <a href="movie.php?id=<?= $film['id'] ?>">
                    <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                    <h3><?= htmlspecialchars($film['title']) ?></h3>
                </a>
                <p><?= htmlspecialchars($film['director']) ?></p>
                <p><?= number_format($film['price'], 2, ',', ' ') ?> €</p>
                <form action="cart_add.php" method="post">
                    <input type="hidden" name="movie_id" value="<?= $film['id'] ?>">
                    <button type="submit">Ajouter au panier</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require("./includes/footer.php"); ?>