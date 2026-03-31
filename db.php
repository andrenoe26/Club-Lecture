<?php

$host = "localhost";
$identifiant = "root";
$password = "";
$dbname ="lecture_app";
$encodage ="utf8mb4";

$conn = mysqli_connect($host,$identifiant,$password,$dbname);

if (!$conn){
   die("connexion échoué :". mysqli_connect_error() );
}

mysqli_set_charset($conn, $encodage);

//echo "connexion réussie a la base de données !";
// comment crée  un compte prédéfinie pour l'admin ?
// admin@gmail.com admin1234


?>