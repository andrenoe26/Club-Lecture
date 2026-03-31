
<?php

session_start();
if(!isset($_SESSION["session_users"])){
 header("Location: connexion.php");
    exit;
 };
    

  include "db.php";

 $requet = "SELECT * FROM books";

 $result = mysqli_query($conn,$requet);
 
 
?>    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="navi.css">
     <link rel="stylesheet" href="livres.css">
     <link rel="stylesheet" href="block_livres.css">
</head>
<body>
  
   
<center>
     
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


 <div class="livres_bg">
    <?php
            while( $row = mysqli_fetch_assoc($result)){ 
     ?>
     <a class ="a_livres" href="detail_livres_client.php?id=<?= $row['id']; ?>">
       <div class="livres_block">
        <img src="<?=$row["cover_path"];?>" alt="">
        <h3><?=$row["titre"];?></h3>
        <P>par <?=$row["auteur"];?></P>
    </a>
    </div>
    <?php
       };
      ?> 
    </div>

    
    

     


   <script src="lecture.js"></script>  
   </center>
</body>


</html>