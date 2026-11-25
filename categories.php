<?php
require("./includes/db.php");
$pdo = getDbConnection();

// On récupère l'id de la catégorie dans l'URL (0 s'il est absent)
$id = (int) ($_GET['id'] ?? 0);

// On affiche nom de la catégorie (Action, Drame ou Science-fiction)
$requete = $pdo->prepare("SELECT nom FROM categories WHERE id_categorie = ?");
$requete->execute([$id]);
$categorie = $requete->fetch();

// Si la catégorie est introuvable on retourne à l'accueil
if (!$categorie) {
    header("Location: index.php");
    exit;
}

// On affiche tous les films de cette catégorie, triés par titre
$requete = $pdo->prepare("SELECT id_film, titre, prix, image FROM films WHERE id_categorie = ? ORDER BY titre");
$requete->execute([$id]);
$films = $requete->fetchAll();

$titre = $categorie['nom'] . ' - IMDb & Co';
require("./includes/header.php");
?>

<section>
    <h1><?= htmlspecialchars($categorie['nom']) ?></h1>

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
