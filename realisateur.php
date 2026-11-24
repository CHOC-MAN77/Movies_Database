<?php
require './includes/db.php';
$pdo = getDbConnection();

// L'id du réalisateur dans l'URL
$id = (int) ($_GET['id'] ?? 0);

// Le réalisateur
$stmt = $pdo->prepare('SELECT name FROM directors WHERE id = ?');
$stmt->execute([$id]);
$realisateur = $stmt->fetch();

// Si le Réalisateur est introuvable : retour à l'accueil
if (!$realisateur) {
    header('Location: index.php');
    exit;
}

// Tous ses films
$stmt = $pdo->prepare('SELECT id, title, price, image FROM movies WHERE director_id = ? ORDER BY title');
$stmt->execute([$id]);
$films = $stmt->fetchAll();

$titre = 'Films de ' . $realisateur['name'] . ' - CinéVillage';
require './includes/header.php';
?>

<h1>Films de <?= htmlspecialchars($realisateur['name']) ?></h1>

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

<?php require './includes/footer.php'; ?>