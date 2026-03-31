<?php
session_start();
if(!isset($_SESSION["session_users"])){
    header("Location: connexion.php");
    exit;

   
};



 include "db.php";
 $requete = "SELECT * FROM sessions";

$result = mysqli_query($conn,$requete);

?>                                                                                  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="navi.css">
    <link rel="stylesheet" href="evenblocks.css">
    <title>dashboard</title>
</head>
<body>
<center>

    <header>
       
    <nav>
        <ul>
            <?php if ($_SESSION["session_role"] === "administrateur" || $_SESSION["session_role"] === "moderateur" ){?>
            <li>  <a href="dashboard.php"><i class="fa-solid fa-chart-bar" style="color: "></i> Dashboard</a></li>
            <li><a href="gestion_livres.php"><i class="fa-solid fa-book-open"></i> Livres</a></li>
            <?php }else {?>
             <li>  <a href="acceuil.php"><i class="fa-solid fa-chart-bar" style="color: "></i> Accueil</a></li>
            <li><a href="livres_client.php"><i class="fa-solid fa-book-open" style="color: "></i> Bibliothèque</a></li>
            <?php }?>
            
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
             <img src="utilisateur.png">  <strong><?= $_SESSION["session_nom"]?></strong>  <div class="menu_btn">▾</div>
           </div>

           <ul class="nav_links" id="nav_links">
                    <li><a href="#" class="btn"> <i class="fa-solid fa-gear" ></i>Options</a></li>
                    <li><a href="deconn.php" class="btn"> <i class="fa-solid fa-arrow-right-from-bracket" ></i>Quitter</a></li>
            </ul>
        </a>
       
          
           
    </nav>
     <h2>Suivez le Calendrier des événements</h2>
  </header>
       

   <div class="bg_evenblock">
   <?php
            while($row = mysqli_fetch_assoc($result)){ 
       ?>
    <div class="even_block">
        <div class="participer">
        <a href="">participer</a>
        </div>
        <img src="CL.png" alt="">
        <h3><?=$row["titre"];?></h3>
        <p class="lieu2"><i class="fa-solid fa-location-dot" style="color: rgb(30, 48, 80);"></i> <?=$row["lieu"];?></p>
        <p class ="desc"><?=$row["description"];?></p>
        <p class="date"><i class="fa-solid fa-calendar" style="color: rgb(30, 48, 80);"></i> <?=date( "y.m.d",strtotime($row["date_heure"]));?></p>
    </div>

   </div>    


     <?php
       };
      ?> 

 
 


</center>  

<script src="lecture.js"></script>  
</body>
</html>