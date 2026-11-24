<?php require("./includes/db.php");

    $pdo = getDbConnection();

// On Récupère l'id du film dans l'URL (0 s'il est absent)
$id = (int) ($_GET['id'] ?? 0);

// 2. Le film, avec le nom de son réalisateur et de sa catégorie
$stmt = $pdo->prepare('
    SELECT m.id, m.title, m.price, m.image, m.director_id,
           d.name AS director, c.name AS category
    FROM movies m
    JOIN directors d ON d.id = m.director_id
    JOIN categories c ON c.id = m.category_id
    WHERE m.id = ?');

$stmt->execute([$id]);
$film = $stmt->fetch();

// 3. Film introuvable : retour à l'accueil
if (!$film) {
    header('Location: index.php');
    exit;
}

// 4. Ses acteurs
$stmt = $pdo->prepare('
    SELECT a.name
    FROM actors a
    JOIN movie_actors ma ON ma.actor_id = a.id
    WHERE ma.movie_id = ?');

$stmt->execute([$id]);
$acteurs = $stmt->fetchAll(PDO::FETCH_COLUMN);

$titre = $film['title'] . ' - CinéVillage';

require("./includes/header.php"); 
?>
    <div class="detail-film">

          <div class="img-film">
            <img src="images/<?= htmlspecialchars($film['image']) ?>" alt="Affiche de <?= htmlspecialchars($film['title']) ?>">
          </div>

          <div class="film-info">
            <h1><?= htmlspecialchars($film['title'])?></h1>

            <p><strong>Catégorie :</strong>

                <?= htmlspecialchars($film['category'])?>
            </p>

            <p><strong>Réalisateur :</strong>
                <a href="realisateur.php?id=<?= $film['director_id'] ?>">
                    <?= htmlspecialchars($film['director'])?>
                </a>
            </p>

            <p><strong>Acteurs :</strong>
                <?= htmlspecialchars(implode(',', $acteurs))?>
            </p>

            <p><strong>Prix :</strong>
                <?= number_format($film['price'], 2, ',', ' ') ?> €
            </p>

            <form action="ajout_panier.php" method="post">
                <input type="hidden" name="movie_id" value="<?= $film['id'] ?>">
                <button type="submit">Ajouter au panier</button>
            </form>
          </div>

<hr>

            <h1>Résumé</h1>

            <p>
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Molestiae maxime nihil, voluptates distinctio numquam quas totam consequuntur esse nemo impedit.
                Mollitia ex ut repudiandae deleniti odit molestiae expedita dicta necessitatibus.
            </p>
          </div>
    </div>

<?php require("./includes/footer.php"); ?>