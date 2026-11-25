<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Déjà connecté : pas besoin de s'inscrire
if (isset($_SESSION['id_utilisateur'])) {
    header("Location: index.php");
    exit;
}

$erreurs = [];
$nom = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    // Vérification des champs
    if ($nom == "") {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'email n'est pas valide.";
    }
    if (strlen($motDePasse) < 8) {
        $erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";
    }
    if ($motDePasse != $confirmation) {
        $erreurs[] = "Les deux mots de passe ne sont pas identiques.";
    }

    // On vérifie si l'email est déjà utilisé
    if (count($erreurs) == 0) {
        $requete = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $requete->execute([$email]);
        if ($requete->fetch()) {
            $erreurs[] = "Cet email est déjà utilisé.";
        }
    }

    // Tout est bon, on crée le compte (le mot de passe est enregistré haché, jamais en clair)
    if (count($erreurs) == 0) {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe_hash) VALUES (?, ?, ?)");
        $requete->execute([$nom, $email, $hash]);

        // On connecte directement le nouvel utilisateur
        $_SESSION['id_utilisateur'] = $pdo->lastInsertId();
        $_SESSION['nom_utilisateur'] = $nom;
        header("Location: index.php");
        exit;
    }
}

$titre = "Inscription - IMDb & Co";
require("./includes/header.php");
?>

<section class="formulaire">
    <h1>Créer un compte</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php endforeach; ?>

    <form method="post">
        <label>Nom
            <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </label>
        <label>Mot de passe
            <input type="password" name="mot_de_passe" required>
        </label>
        <label>Confirmer le mot de passe
            <input type="password" name="confirmation" required>
        </label>
        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</section>

<?php require("./includes/footer.php"); ?>
