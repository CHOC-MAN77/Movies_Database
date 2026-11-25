<?php
require("./includes/db.php");
$pdo = getDbConnection();

// Le texte tapé dans la barre de recherche
$recherche = "";
if (isset($_GET['recherche'])) {
    $recherche = trim($_GET['recherche']);
}

// On cherche les films dont le titre ou le réalisateur correspond à ce qui a été tapé
$films = [];
if ($recherche != "") {
    // LIKE avec % permet de trouver le mot même s'il est au milieu du texte
    $requete = $pdo->prepare("SELECT films.id_film, films.titre, films.prix, films.image, realisateurs.nom AS realisateur
                              FROM films
                              JOIN realisateurs ON realisateurs.id_realisateur = films.id_realisateur
                              WHERE films.titre LIKE ? OR realisateurs.nom LIKE ?");

    // Il y a deux ? dans la requête, donc on donne deux fois le mot recherché
    $requete->execute(["%$recherche%", "%$recherche%"]);
    $films = $requete->fetchAll();
}

$titre = "Recherche - IMDb & Co";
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
                <a href="movie.php?id=<?= $film['id_film'] ?>">
                    <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                    <h3><?= htmlspecialchars($film['titre']) ?></h3>
                </a>
                <p><?= htmlspecialchars($film['realisateur']) ?></p>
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
