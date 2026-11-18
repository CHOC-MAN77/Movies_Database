<?php
    function getDbConnection(){
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "userDb";

        // create connection
        $connection = new mysqli($servername, $username, $password, $dbname);
        if($connection ->connect_error){
            die(">Connection echouée: " . $connection->connect_error);
        }
        return $connection;
    }
?>