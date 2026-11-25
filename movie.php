<?php
require("./includes/db.php");
$pdo = getDbConnection();

// On récupère l'id du film dans l'URL (0 s'il est absent)
$id = (int) ($_GET['id'] ?? 0);

// On récupère le film avec le nom de son réalisateur et de sa catégorie.
// La table films ne contient que leurs numéros (id), donc on fait un JOIN pour aller chercher les noms dans les tables realisateurs et categories.
$requete = $pdo->prepare("SELECT f.id_film, f.titre, f.prix, f.image, f.id_realisateur,
                                 r.nom AS realisateur, c.nom AS categorie
                          FROM films f
                          JOIN realisateurs r ON r.id_realisateur = f.id_realisateur
                          JOIN categories c ON c.id_categorie = f.id_categorie
                          WHERE f.id_film = ?");
$requete->execute([$id]);
$film = $requete->fetch();

// Si le film est introuvable, on retourne à l'accueil
if (!$film) {
    header("Location: index.php");
    exit;
}

// On affiche les acteurs du film, grâce à la table de liaison films_acteurs
$requete = $pdo->prepare("SELECT a.nom
                          FROM acteurs a
                          JOIN films_acteurs fa ON fa.id_acteur = a.id_acteur
                          WHERE fa.id_film = ?");
$requete->execute([$id]);

// On récupère seulement les noms des acteurs, dans une liste simple
$acteurs = $requete->fetchAll(PDO::FETCH_COLUMN);

$titre = $film['titre'] . ' - IMDb & Co';
require("./includes/header.php");
?>

<div class="detail-film">

    <div class="img-film">
        <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="Affiche de <?= htmlspecialchars($film['titre']) ?>">
    </div>

    <div class="film-info">
        <h1><?= htmlspecialchars($film['titre']) ?></h1>

        <p><strong>Catégorie :</strong>
            <?= htmlspecialchars($film['categorie']) ?>
        </p>

        <p><strong>Réalisateur :</strong>
            <a href="realisateur.php?id=<?= $film['id_realisateur'] ?>">
                <?= htmlspecialchars($film['realisateur']) ?>
            </a>
        </p>

        <p><strong>Acteurs :</strong>
            <?= htmlspecialchars(implode(', ', $acteurs)) ?>
        </p>

        <p><strong>Prix :</strong>
            <?= number_format($film['prix'], 2, ',', ' ') ?> €
        </p>

        <form action="ajout_panier.php" method="post">
            <input type="hidden" name="id_film" value="<?= $film['id_film'] ?>">
            <button type="submit">Ajouter au panier</button>
        </form>
    </div>

</div>

<?php require("./includes/footer.php"); ?>
