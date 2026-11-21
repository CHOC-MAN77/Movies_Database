<?php
    function getDbConnection(){
        $host = "127.0.0.1";
        $port = 3307;
        $username = "root";
        $password = "";
        $dbname = "cinevillage";

        // create connection
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    } 
