<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$estConnecte = isset($_SESSION['id_utilisateur']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'IMDb & Co') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="header">
    <a href="index.php" class="logo">
        <h1>IMDb & Co</h1>
    </a>

    <nav class="nav">
        <a href="index.php">Accueil</a>
        <a href="categories.php?id=1">Action</a>
        <a href="categories.php?id=3">Science Fiction</a>
        <a href="categories.php?id=2">Drame</a>
    </nav>

    <form action="recherche.php" method="get" class="search">
        <input type="search" name="recherche" placeholder="Titre ou réalisateur" required>
        <button type="submit" aria-label="Rechercher">🔍</button>
    </form>

    <nav class="nav-user">
        <?php if ($estConnecte): ?>
            <a href="panier.php">Panier</a>
            <a href="profile.php">Profil</a>
            <a href="deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="connexion.php">Connexion</a>
            <a href="inscription.php">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
<main>
