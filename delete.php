<?php

include "db.php";


$id = $_GET["id"];

$requet = "DELETE FROM users WHERE id = ? ";

$prepare = mysqli_prepare($conn,$requet);

mysqli_stmt_bind_param($prepare,"i",$id);

if (mysqli_stmt_execute($prepare)) {
     echo "utilisateur supprimer avec succés";
     header("location:gestion_memebre.php");
     exit();
}
?>