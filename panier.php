<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Le panier est réservé aux utilisateurs connectés
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = $_SESSION['id_utilisateur'];

// Traitement des boutons
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['action'])) {

    // Supprimer un seul film (l'utilisateur ne peut supprimer que c'est propre film)
    if ($_POST['action'] == "supprimer") {
        $requete = $pdo->prepare("DELETE FROM panier WHERE id_utilisateur = ? AND id_film = ?");
        $requete->execute([$idUtilisateur, (int) $_POST['id_film']]);
    }

    // Vider tout le panier
    if ($_POST['action'] == "vider") {
        $requete = $pdo->prepare("DELETE FROM panier WHERE id_utilisateur = ?");
        $requete->execute([$idUtilisateur]);
    }

    // Quand on clique sur "commander"
    if ($_POST['action'] == "commander") {
        // On enregistre chaque film du panier comme acheté.
        // Le JOIN avec la table films sert à récupérer le prix du film.
        $requete = $pdo->prepare("INSERT INTO achats (id_utilisateur, id_film, prix)
                                  SELECT panier.id_utilisateur, panier.id_film, films.prix
                                  FROM panier
                                  JOIN films ON films.id_film = panier.id_film
                                  WHERE panier.id_utilisateur = ?");
        $requete->execute([$idUtilisateur]);

        //Les films sont achetés, donc on vide le panier
        $requete = $pdo->prepare("DELETE FROM panier WHERE id_utilisateur = ?");
        $requete->execute([$idUtilisateur]);

        header("Location: profile.php");
        exit;
    }

    // On recharge la page 
    header("Location: panier.php");
    exit;
}

// Les films du panier, dans l'ordre où ils ont été ajoutés
$requete = $pdo->prepare("SELECT films.id_film, films.titre, films.prix, films.image
                          FROM panier
                          JOIN films ON films.id_film = panier.id_film
                          WHERE panier.id_utilisateur = ?
                          ORDER BY panier.ajoute_le");
$requete->execute([$idUtilisateur]);
$films = $requete->fetchAll();

// Le total
$total = 0;
foreach ($films as $film) {
    $total = $total + $film['prix'];
}

$titre = "Panier - IMDb & Co";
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
                    <td><img src="images/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>" width="60"></td>
                    <td><a href="movie.php?id=<?= $film['id_film'] ?>"><?= htmlspecialchars($film['titre']) ?></a></td>
                    <td><?= number_format($film['prix'], 2, ',', ' ') ?> €</td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_film" value="<?= $film['id_film'] ?>">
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
