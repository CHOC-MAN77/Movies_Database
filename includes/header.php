<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$estConnecte = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'CinéVillage') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">
        <img src="images/logo.png" alt="CinéVillage">
    </a>

    <nav class="nav">
        <a href="index.php">Accueil</a>
        <a href="category.php?id=1">Action</a>
        <a href="category.php?id=2">Drame</a>
    </nav>

    <form action="search.php" method="get" class="search">
        <input type="search" name="q" placeholder="Titre ou réalisateur" required>
        <button type="submit" aria-label="Rechercher">🔍</button>
    </form>

    <nav class="nav-user">
        <?php if ($estConnecte): ?>
            <a href="cart.php">Panier</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a href="register.php">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
<main>