<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Le panier est réservé aux utilisateurs connectés
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$idUtilisateur = $_SESSION['user_id'];

// Traitement des boutons
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['action'])) {

    // Supprimer un seul film
    if ($_POST['action'] == "supprimer") {
        $requete = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ? AND movie_id = ?");
        $requete->execute([$idUtilisateur, (int) $_POST['movie_id']]);
    }

    // Vider tout le panier
    if ($_POST['action'] == "vider") {
        $requete = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $requete->execute([$idUtilisateur]);
    }

    // Commander : les films passent dans les achats, puis le panier est vidé
    if ($_POST['action'] == "commander") {
        $requete = $pdo->prepare("INSERT INTO purchases (user_id, movie_id, price)
                                  SELECT cart_items.user_id, cart_items.movie_id, movies.price
                                  FROM cart_items
                                  JOIN movies ON movies.id = cart_items.movie_id
                                  WHERE cart_items.user_id = ?");
        $requete->execute([$idUtilisateur]);

        $requete = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $requete->execute([$idUtilisateur]);

        header("Location: profile.php");
        exit;
    }

    // On recharge la page pour éviter de renvoyer le formulaire avec F5
    header("Location: panier.php");
    exit;
}

// Les films du panier
$requete = $pdo->prepare("SELECT movies.id, movies.title, movies.price, movies.image
                          FROM cart_items
                          JOIN movies ON movies.id = cart_items.movie_id
                          WHERE cart_items.user_id = ?
                          ORDER BY cart_items.added_at");
$requete->execute([$idUtilisateur]);
$films = $requete->fetchAll();

// Le total
$total = 0;
foreach ($films as $film) {
    $total = $total + $film['price'];
}

$titre = "Panier - CinéVillage";
require("./includes/header.php");
?>

<section class="panier">
    <h1>Votre panier</h1>

    <?php if (count($films) == 0): ?>
        <p>Votre panier est vide.</p>
        <p><a href="index.php">Découvrir nos films</a></p>
    <?php else: ?>

        <table>
            <?php foreach ($films as $film): ?>
                <tr>
                    <td><img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['title']) ?>" width="60"></td>
                    <td><a href="movie.php?id=<?= $film['id'] ?>"><?= htmlspecialchars($film['title']) ?></a></td>
                    <td><?= number_format($film['price'], 2, ',', ' ') ?> €</td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="movie_id" value="<?= $film['id'] ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="total">Total : <?= number_format($total, 2, ',', ' ') ?> €</p>

        <form method="post">
            <input type="hidden" name="action" value="vider">
            <button type="submit">Vider le panier</button>
        </form>

        <form method="post">
            <input type="hidden" name="action" value="commander">
            <button type="submit">Commander</button>
        </form>

    <?php endif; ?>
</section>

<?php require("./includes/footer.php"); ?>