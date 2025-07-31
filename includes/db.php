<?php
    $host = "localhost";
    $name = "root";
    $pass = "";
    $db_name = "electromart";

    $pdo = new mysqli($host,$name,$pass,$db_name);

    if($pdo ->connect_error){
        die ("Connection Failed:".$pdo->connect_error);
    }
?>