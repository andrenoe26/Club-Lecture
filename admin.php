<?php

include "db.php";
$nom = "admin";
$email = "admin@gmail.com";
$mdp = "admin1234";
$role = "administrateur";
$statut = "actif";
$mdphash = password_hash($mdp, PASSWORD_DEFAULT);

$requet = "INSERT INTO users (nom,email,password_hash,role,statut) values(?,?,?,?,?)";
   $preparation = mysqli_prepare($conn,$requet);

   mysqli_stmt_bind_param($preparation,"sssss",$nom,$email,$mdphash,$role,$statut);

  if (mysqli_stmt_execute($preparation)){
      echo "Admin ajoutée avec succes";
  }else{
    echo "Erreur : " . mysqli_error($conn);
  };
 


?>