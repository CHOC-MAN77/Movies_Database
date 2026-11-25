<?php
require './includes/db.php';
$pdo = getDbConnection();

// L'id du réalisateur dans l'URL
$id = (int) ($_GET['id'] ?? 0);

// Le nom du réalisateur
$requete = $pdo->prepare("SELECT nom FROM realisateurs WHERE id_realisateur = ?");
$requete->execute([$id]);
$realisateur = $requete->fetch();

// Si le réalisateur introuvable alor retour à l'accueil
if (!$realisateur) {
    header("Location: index.php");
    exit;
}

// Tous les films du réalisateur, triés par titre
$requete = $pdo->prepare("SELECT id_film, titre, prix, image FROM films WHERE id_realisateur = ? ORDER BY titre");
$requete->execute([$id]);
$films = $requete->fetchAll();

$titre = 'Films de ' . $realisateur['nom'] . ' - IMDb & Co';
require './includes/header.php';
?>

<h1>Films de <?= htmlspecialchars($realisateur['nom']) ?></h1>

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

<?php require './includes/footer.php'; ?>
