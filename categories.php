


<?php require("./includes/header.php"); 
    require("./includes/db.php");

    $pdo = getDbConnection();
    $film = $pdo->query('SELECT ')->fetchAll();
?>

    <section>
    <h2>Action</h2>
    
    <div class="films">
        <?php foreach ($films as $film): ?>
            <article class="film">
                <a href="movie.php?id=<?= $film['id'] ?>">
                    <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                    <h3><?= htmlspecialchars($film['title']) ?></h3>
                </a>
                <p><?= number_format($film['price'], 2, ',', ' ') ?> €</p>
                <form action="cart_add.php" method="post">
                    <input type="hidden" name="movie_id" value="<?= $film['id'] ?>">
                    <button type="submit">Ajouter au panier</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Drame</h2>
    
    <div class="films">
        <?php foreach ($films as $film): ?>
            <article class="film">
                <a href="movie.php?id=<?= $film['id'] ?>">
                    <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                    <h3><?= htmlspecialchars($film['title']) ?></h3>
                </a>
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