<?php
    function getDbConnection(){
        $host = "127.0.0.1";
        $port = 3307;
        $username = "root";
        $password = "";
        $dbname = "imdb_co";

        // create connection (utf8mb4 pour afficher correctement les accents)
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $pdo;
    }
