<?php
include "db.php";

$id = $_GET["id"];

$requete = "SELECT * FROM users WHERE id = $id";

$prepare = mysqli_query($conn,$requete);

$res = mysqli_fetch_assoc($prepare);


if (isset($_POST["modif"])) {

    $id = $_GET["id"];

  $nom = $_POST["nom"];
  $email = $_POST["email"];

  $requete = "UPDATE users SET nom ='$nom', email ='$email', WHERE id = $id ";

  $prepare = mysqli_query($conn,$requete);

  if ($prepare) {
    echo "utilisateurs modifier avec succès";
    header("location:gestion_membre.php");
    exit();
  };
};


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
 <form action="#" method="post">
     <label for="nom">Nom</label>
     <input type="nom" name="nom" required value= "<?= $res["nom"] ?>"><br><br>

      <label for="email">Email</label>
     <input type="email" name="email" required value="<?= $res["email"] ?>" ><br><br>
     

     <button type="submit" name="modif">Modifier</button>
    </form>
</body>
</html>