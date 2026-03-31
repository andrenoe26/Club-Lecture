
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
   $email = $_POST["email"];
   $mdp = $_POST["mot_de_passe"];

   if (empty($email || $mdp)){
      echo "Veuillez remplir tous les champs";
      exit;
   };

   include "db.php";   

 $email = $_POST["email"];

 $requet = "SELECT * FROM users WHERE email = ?";

 $preparation = mysqli_prepare($conn,$requet);

 mysqli_stmt_bind_param($preparation,"s",$email);

 mysqli_stmt_execute($preparation);

 $resultat =  mysqli_stmt_get_result($preparation);
 if (mysqli_num_rows($resultat) > 0){
    $user = mysqli_fetch_assoc($resultat);

    if(password_verify($mdp,$user["password_hash"])){
        session_start();
          $_SESSION["session_users"] = $user["id"];
            $_SESSION["session_nom"] = $user["nom"];
            $_SESSION["session_email"] = $user["email"];
            $_SESSION["session_role"] = $user["role"];
            $_SESSION["session_statut"] = $user["statut"];
            if ( $_SESSION["session_role"]  !== "administrateur"){
                header("Location: acceuil.php");
            }else{
              header("Location: dashboard.php");
            };
           
            exit;

    };
 };




};
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="connexion.css">
</head>
<body>
   <img class="logo" src="logo.png" alt="">
   <div class="logoback">
      
   </div>
   
<center>

<div class="block">
<h2>Connexion</h2>
<p>Premièr fois ? <a href="inscription.php" class = "signup"><span>enregistré vous ici</span></a></p>
</div>
    <form action="#" method="post">
     <input type="email" name="email" placeholder="E-mail"required><br><br>
     <input type="password" name="mot_de_passe" required placeholder=" mot de passe"><br><br>
    <button type="submit" name="login" class="btn">Se connecter</button>
    </form>
    <span class="firstsp">s'identifier avec le lien magique</span>

    <p class="policy">vous reconnaissez avoir lu et accepté nos <br> <a href="">conditions  d'utilisation </a>
      et notre <a href="">politique de confidentialité</a> </p>
</body>

</center>
</html>