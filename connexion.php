<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$erreur = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];

    // On cherche l'utilisateur par son email
    $requete = $pdo->prepare("SELECT id, name, password_hash FROM users WHERE email = ?");
    $requete->execute([$email]);
    $utilisateur = $requete->fetch();

    // On vérifie le mot de passe avec le hash enregistré
    if ($utilisateur && password_verify($motDePasse, $utilisateur['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $utilisateur['id'];
        $_SESSION['user_name'] = $utilisateur['name'];
        header("Location: index.php");
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$titre = "Connexion - CinéVillage";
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