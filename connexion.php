<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

if (isset($_SESSION['id_utilisateur'])) {
    header("Location: index.php");
    exit;
}

$erreur = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];

    // On cherche l'utilisateur par son email
    $requete = $pdo->prepare("SELECT id_utilisateur, nom, mot_de_passe_hash FROM utilisateurs WHERE email = ?");
    $requete->execute([$email]);
    $utilisateur = $requete->fetch();

    // On compare le mot de passe tapé avec le hash enregistré
    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
        // Nouvel identifiant de session pour éviter le vol de session
        session_regenerate_id(true);

        // On garde l'utilisateur en session : il est maintenant connecté
        $_SESSION['id_utilisateur'] = $utilisateur['id_utilisateur'];
        $_SESSION['nom_utilisateur'] = $utilisateur['nom'];
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$titre = "Connexion - IMDb & Co";
require("./includes/header.php");
?>

<section class="formulaire">
    <h1>Se connecter</h1>

    <?php if ($erreur != ""): ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Email
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </label>
        <label>Mot de passe
            <input type="password" name="mot_de_passe" required>
        </label>
        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</section>

<?php require("./includes/footer.php"); ?>
