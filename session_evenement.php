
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
    <title>Document</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="navi.css">
     <link rel="stylesheet" href="eve.css">
     <link rel="stylesheet" href="evenblocks.css">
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
<p><i class="fa-solid fa-square-plus" style="color: rgb(234, 235, 238);"></i> Ajouter un événement</p>
</div>
       <?php
            while($row = mysqli_fetch_assoc($result)){ 
       ?>

   <div class="bg_evenblock">

    <div class="even_block">

      <div class="btnblock_even">
          <div class="modifier">
          <a href="">Modifier</a>
          </div>
          <div class="modifier">
            <a href="">Modifier</a>
         </div>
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

 <!-- block evenement -->  
 <div class="blockeven_bg">

<div class="blockeven">
<div class="block">
<p class = "p_block">Créer Evenement</p>
</div>

<i class=" fa-croix fa-solid fa-xmark" style="color: rgb(172, 173, 174);"></i>

    <form action="insertion_even.php" method="post">

    <label for="lieu" class="lieu">Choisir un lieu</label><br>
     <select name="lieu">
        <option value="" disabled selected>Lieu</option>
        <option value="62 bis rue Gay-Lussac">62 bis rue Gay-Lussac</option>
        <option value="8 rue Léon schwartzenberg">8 rue Léon schwartzenberg</option>
        <option value="25 Rue des jeuneurs">25 Rue des jeuneurs</option>
     </select><br>

       <label for="livres" class="livres">Livres</label><br>
      <select name="book_id" class = "livres_input">
       <option value="1">amazing spider-man</option>
      </select>

       <label for="titre" class="titre">Titre</label><br>
       <input type="text" name="titre" class="other_input" placeholder="Titre de l'événement" required>

       <label for="titre" class="titre">Liens</label><br>
       <input type="url" name="liens" class="other_input" placeholder="Lien (visioconférence)">

      


     <div class="datetime">
      <label for="jour" class="jour" >Date</label>
      <input type="date" name="date"> 
      <input type="time" name="heure"> 
     </div>

     <textarea name="description" placeholder="Description"></textarea>
     <div class="ligne"></div>
     <button type="submit" name="signin" class="btn_even">Créer un Evenement</button>
    

    <label for=""></label>
    </form>
</div>

 </div>


<!--Fin block evenement -->  

   <script src="lecture.js"></script>  
   </center>
</body>


</html>