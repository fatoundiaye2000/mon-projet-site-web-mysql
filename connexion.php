<?php

 

 $host = 'localhost';
 $dbname = 'mission3';
 $username = 'root';
 $password = 'root';
 

try {
   
    $connexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    echo "Connexion réussie à la base $dbname.";
} catch (PDOException $pe) {
    die("Echec de connexion $dbname :" . $pe->getMessage());
}

 

?>