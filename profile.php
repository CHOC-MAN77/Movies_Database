<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Page réservée aux utilisateurs connectés
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = $_SESSION['user_id'];
$erreurs = [];
$succes = "";

// Changement de mot de passe
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $ancien = $_POST['ancien'];
    $nouveau = $_POST['nouveau'];
    $confirmation = $_POST['confirmation'];

    // On récupère le mot de passe actuel (haché)
    $requete = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $requete->execute([$idUtilisateur]);
    $utilisateur = $requete->fetch();

    if (!password_verify($ancien, $utilisateur['password_hash'])) {
        $erreurs[] = "Le mot de passe actuel est incorrect.";
    }
    if (strlen($nouveau) < 8) {
        $erreurs[] = "Le nouveau mot de passe doit faire au moins 8 caractères.";
    }
    if ($nouveau != $confirmation) {
        $erreurs[] = "Les deux nouveaux mots de passe ne sont pas identiques.";
    }

    if (count($erreurs) == 0) {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $requete->execute([$hash, $idUtilisateur]);
        $succes = "Votre mot de passe a bien été modifié.";
    }
}

// Les infos de l'utilisateur
$requete = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$requete->execute([$idUtilisateur]);
$utilisateur = $requete->fetch();

// Les films achetés
$requete = $pdo->prepare("SELECT movies.id, movies.title, movies.image, purchases.price, purchases.purchased_at
                          FROM purchases
                          JOIN movies ON movies.id = purchases.movie_id
                          WHERE purchases.user_id = ?
                          ORDER BY purchases.purchased_at DESC");
$requete->execute([$idUtilisateur]);
$achats = $requete->fetchAll();

$titre = "Mon profil - CinéVillage";
require("./includes/header.php");
?>

<section class="profil">

    <div class="profil-entete">
        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($utilisateur['name'], 0, 1))) ?></div>
        <div>
            <h1><?= htmlspecialchars($utilisateur['name']) ?></h1>
            <p><?= htmlspecialchars($utilisateur['email']) ?></p>
        </div>
    </div>

    <nav class="profil-menu">
        <a href="#achats" class="bouton">Mes achats</a>
        <a href="#mot-de-passe" class="bouton bouton-secondaire">Changer mon mot de passe</a>
        <a href="logout.php" class="bouton bouton-secondaire">Déconnexion</a>
    </nav>

    <div id="achats" class="profil-bloc">
        <h2>Mes films achetés (<?= count($achats) ?>)</h2>

        <?php if (count($achats) == 0): ?>
            <p>Vous n'avez encore acheté aucun film.</p>
            <a href="index.php" class="bouton">Découvrir nos films</a>
        <?php else: ?>
            <div class="achats">
                <?php foreach ($achats as $achat): ?>
                    <a href="movie.php?id=<?= $achat['id'] ?>" class="achat">
                        <img src="images/<?= htmlspecialchars($achat['image']) ?>" alt="<?= htmlspecialchars($achat['title']) ?>">
                        <div>
                            <h3><?= htmlspecialchars($achat['title']) ?></h3>
                            <p>Acheté le <?= date("d/m/Y", strtotime($achat['purchased_at'])) ?></p>
                            <p><?= number_format($achat['price'], 2, ',', ' ') ?> €</p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div id="mot-de-passe" class="profil-bloc">
        <h2>Changer mon mot de passe</h2>

        <?php foreach ($erreurs as $erreur): ?>
            <p class="erreur"><?= $erreur ?></p>
        <?php endforeach; ?>

        <?php if ($succes != ""): ?>
            <p class="succes"><?= $succes ?></p>
        <?php endif; ?>

        <form method="post" action="#mot-de-passe">
            <label>Mot de passe actuel
                <input type="password" name="ancien" required>
            </label>
            <label>Nouveau mot de passe
                <input type="password" name="nouveau" required>
            </label>
            <label>Confirmer le nouveau mot de passe
                <input type="password" name="confirmation" required>
            </label>
            <button type="submit">Modifier</button>
        </form>
    </div>

</section>

<?php require("./includes/footer.php"); ?>