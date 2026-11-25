<?php
session_start();
require("./includes/db.php");
$pdo = getDbConnection();

// Si l'utilisateur n'est pas connecté on l'envoie vers la connexion
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: connexion.php");
    exit;
}

// On ajoute le film, si le formulaire a bien été envoyé
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['id_film'])) {
    $idFilm = (int) $_POST['id_film'];

    //si le film est déjà dans le panier, la requête ne fait rien
    $requete = $pdo->prepare("INSERT IGNORE INTO panier (id_utilisateur, id_film) VALUES (?, ?)");
    $requete->execute([$_SESSION['id_utilisateur'], $idFilm]);
}

header("Location: panier.php");
exit;
