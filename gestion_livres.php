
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
     <link rel="stylesheet" href="livress.css">
     <link rel="stylesheet" href="block_livres.css">
</head>
<body>
  
   
<center>
     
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
               <li><a href="gestion_livres.php"><i class="fa-solid fa-square-poll-horizontal" ></i> Historique</a></li>
                <li> <a href="evenement_client.php"><i class="fa-solid fa-calendar" style="color: rgb(252, 253, 255);"></i> Evenements</a></li>
            <?php }?>
            
              <?php if ($_SESSION["session_role"] === "moderateur" || $_SESSION["session_role"] === "administrateur" ){?>
            <li> <a href="session_evenement.php"><i class="fa-solid fa-calendar" ></i> Evenements</a></li>
             <?php }?>
        </ul>
        <a href="#">
            <div class="profile">
             <img src="utilisateur.png"> <?= $_SESSION["session_nom"]?> <div class="menu_btn">▾</div>
           </div>

           <ul class="nav_links" id="nav_links">
                    <li><a href="#" class="btn"> <i class="fa-solid fa-gear" ></i>Options</a></li>
                    <li><a href="deconn.php" class="btn"> <i class="fa-solid fa-arrow-right-from-bracket" ></i>Quitter</a></li>
            </ul>
        </a> 
    </nav>
<div class="ajouter_even">
<p><i class="fa-solid fa-square-plus" style="color: rgb(234, 235, 238);"></i> Ajouter un Livre</p>
</div>
       

 <div class="livres_bg">
    <?php
            while( $row = mysqli_fetch_assoc($result)){ 
     ?>
     <a class ="a_livres" href="details_livres.php?id=<?= $row['id'] ?>">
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

    
    

     


 <!-- block ajout livres -->  
 <div class="blockeven_bg">

<div class="blockeven">
<div class="block">
<p class = "p_block">Ajouter un Livres</p>
</div>

<i class=" fa-croix fa-solid fa-xmark" style="color: rgb(172, 173, 174);"></i>

    <form action="insertion_livre.php" method="post" enctype="multipart/form-data">

    <label for="lieu" class="titre">Titre du livre</label><br>
     <input type="text" name="titre" class="other_input">

    <label for="livres" class="auteur">Auteur</label><br>
    <input type="text" name="auteur" class="other_input">
      

    <label for="titre" class="desc">Description</label><br>
    <input type="text" name="desc" class="other_input">

    <label for="cover" class = "couvert">Couverture du livre </label>
    <input type="file" name="cover" class = "coverpath" required>

    <label for="titre" class="page">Page total</label><br>
    <input type="number" name="page" class="page_input">

     <div class="ligne"></div>
     <button type="submit" name="submit" class="btn_even">Ajouter</button>
    

    <label for=""></label>
    </form>
</div>

 </div>


<!--Fin block evenement -->  

   <script src="lecture.js"></script>  
   </center>
</body>


</html>