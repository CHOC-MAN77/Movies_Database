<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Pas connecté : on l'envoie vers la connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

// On ajoute le film seulement si le formulaire a bien été envoyé
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['movie_id'])) {
    $idFilm = (int) $_POST['movie_id'];

    // INSERT IGNORE : si le film est déjà dans le panier, MySQL ne fait rien
    $requete = $pdo->prepare("INSERT IGNORE INTO cart_items (user_id, movie_id) VALUES (?, ?)");
    $requete->execute([$_SESSION['user_id'], $idFilm]);
}

header("Location: panier.php");
exit;