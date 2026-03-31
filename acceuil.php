<?php
session_start();
if(!isset($_SESSION["session_users"])){
    header("Location: login.php");
    exit;

   
};



?>                                                                                  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="navi.css">
    <title>Accueil</title>
</head>
<body>
<center>

    <header>
       
     <nav>
        <ul>
             <li>  <a href="acceuil.php"><i class="fa-solid fa-chart-bar" style="color: "></i> Accueil</a></li>
            <li><a href="livres_client.php"><i class="fa-solid fa-book-open" style="color: "></i> Bibliothèque</a></li> 
            <?php if ($_SESSION["session_role"] === "moderateur" || $_SESSION["session_role"] === "administrateur" ){?>
            <li><a href="gestion_membre.php"><i class="fa-solid fa-users"></i> Membres</a></li>
             <?php }else {?>
               <li><a href="#"><i class="fa-solid fa-square-poll-horizontal" ></i> Historique</a></li>
                <li> <a href="evenement_client.php"><i class="fa-solid fa-calendar" style="color: rgb(252, 253, 255);"></i> Evenements</a></li>
            <?php }?>
            
              <?php if ($_SESSION["session_role"] === "moderateur" || $_SESSION["session_role"] === "administrateur" ){?>
            <li> <a href="session_evenement.php"><i class="fa-solid fa-calendar" ></i> Evenements</a></li>
             <?php }?>
        </ul>
        <a href="#">
            <div class="profile">
             <img src="utilisateur.png"> <strong><?= $_SESSION["session_nom"]?></strong> <div class="menu_btn">▾</div>
           </div>

           <ul class="nav_links" id="nav_links">
                    <li><a href="#" class="btn"> <i class="fa-solid fa-gear" ></i>Options</a></li>
                    <li><a href="deconn.php" class="btn"> <i class="fa-solid fa-arrow-right-from-bracket" ></i>Quitter</a></li>
            </ul>
        </a> 
    </nav>
     
  </header>
  <div class="titre_acc">
     <h2> Nouvelle dimension. <br> A vos lectures.</h2>
   <span>Rejoignez une communauté de passionnés, partagez vos avis sur les  derniers <br> best-sellers et découvrez votre prochaine pépite </span>
  </div>

  <button><a href="livres_client.php"> Explorez la Bibliothèque </a></button>


 
 


</center>  

<script src="lecture.js"></script>  
</body>
</html>