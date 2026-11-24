


<?php require("./includes/db.php");

    $pdo = getDbConnection();
    

// On Récupère l'id du film dans l'URL (0 s'il est absent)
$id = (int) ($_GET['id'] ?? 0);

//La catégorie
$stmt = $pdo->prepare('SELECT name FROM categories WHERE id = ?');
$stmt->execute([$id]);
$categorie = $stmt->fetch();

//Si la Catégorie est introuvable : retour à l'accueil
if (!$categorie) {
    header('Location: index.php');
    exit;
}

//Les films de de lacatégorie
$stmt = $pdo->prepare('SELECT id, title, price, image FROM movies WHERE category_id = ? ORDER BY title');
$stmt->execute([$id]);
$films = $stmt->fetchAll();

$titre = $categorie['name'] . ' - CinéVillage';

require("./includes/header.php"); 
?>

    <section>
    <h1><?= htmlspecialchars($categorie['name']) ?></h1>
    
    <div class="films">
        <?php foreach ($films as $film): ?>
            <article class="film">
                <a href="movie.php?id=<?= $film['id'] ?>">
                    <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                    <h3><?= htmlspecialchars($film['title']) ?></h3>
                </a>
                <p><?= number_format($film['price'], 2, ',', ' ') ?> €</p>
                <form action="ajout_panier.php" method="post">
                    <input type="hidden" name="movie_id" value="<?= $film['id'] ?>">
                    <button type="submit">Ajouter au panier</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require("./includes/footer.php"); ?>