<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Page réservée aux utilisateurs connectés
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php");
    exit;
}

$idUtilisateur = $_SESSION['id_utilisateur'];
$erreurs = [];
$succes = "";

// Changement de mot de passe
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $ancien = $_POST['ancien'];
    $nouveau = $_POST['nouveau'];
    $confirmation = $_POST['confirmation'];

    // On récupère le mot de passe actuel (haché)
    $requete = $pdo->prepare("SELECT mot_de_passe_hash FROM utilisateurs WHERE id_utilisateur = ?");
    $requete->execute([$idUtilisateur]);
    $utilisateur = $requete->fetch();

    if (!password_verify($ancien, $utilisateur['mot_de_passe_hash'])) {
        $erreurs[] = "Le mot de passe actuel est incorrect.";
    }
    if (strlen($nouveau) < 8) {
        $erreurs[] = "Le nouveau mot de passe doit faire au moins 8 caractères.";
    }
    if ($nouveau != $confirmation) {
        $erreurs[] = "Les deux nouveaux mots de passe ne sont pas identiques.";
    }

    // Enregistrement du nouveau mot de passe (haché)
    if (count($erreurs) == 0) {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe_hash = ? WHERE id_utilisateur = ?");
        $requete->execute([$hash, $idUtilisateur]);
        $succes = "Votre mot de passe a bien été modifié.";
    }
}

// Les infos de l'utilisateur
$requete = $pdo->prepare("SELECT nom, email FROM utilisateurs WHERE id_utilisateur = ?");
$requete->execute([$idUtilisateur]);
$utilisateur = $requete->fetch();

// On affiche les films achetés, du plus récent au plus ancien (prix payé au moment de l'achat)
$requete = $pdo->prepare("SELECT films.id_film, films.titre, films.image, achats.prix, achats.achete_le
                          FROM achats
                          JOIN films ON films.id_film = achats.id_film
                          WHERE achats.id_utilisateur = ?
                          ORDER BY achats.achete_le DESC");
$requete->execute([$idUtilisateur]);
$achats = $requete->fetchAll();

$titre = "Mon profil - IMDb & Co";
require("./includes/header.php");
?>

<section class="profil">

    <div class="profil-entete">
        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($utilisateur['nom'], 0, 1))) ?></div>
        <div>
            <h1><?= htmlspecialchars($utilisateur['nom']) ?></h1>
            <p><?= htmlspecialchars($utilisateur['email']) ?></p>
        </div>
    </div>

    <nav class="profil-menu">
        <a href="#achats" class="bouton">Mes achats</a>
        <a href="#mot-de-passe" class="bouton bouton-secondaire">Changer mon mot de passe</a>
        <a href="deconnexion.php" class="bouton bouton-secondaire">Déconnexion</a>
    </nav>

    <div id="achats" class="profil-bloc">
        <h2>Mes films achetés (<?= count($achats) ?>)</h2>

        <?php if (count($achats) == 0): ?>
            <p>Vous n'avez encore acheté aucun film.</p>
            <a href="index.php" class="bouton">Découvrir nos films</a>
        <?php else: ?>
            <div class="achats">
                <?php foreach ($achats as $achat): ?>
                    <a href="movie.php?id=<?= $achat['id_film'] ?>" class="achat">
                        <img src="images/<?= htmlspecialchars($achat['image']) ?>" alt="<?= htmlspecialchars($achat['titre']) ?>">
                        <div>
                            <h3><?= htmlspecialchars($achat['titre']) ?></h3>
                            <p>Acheté le <?= date("d/m/Y", strtotime($achat['achete_le'])) ?></p>
                            <p><?= number_format($achat['prix'], 2, ',', ' ') ?> €</p>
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
