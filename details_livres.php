<?php

session_start();
if(!isset($_SESSION["session_users"])){
 header("Location: connexion.php");
    exit;
 };
    
  include "db.php";

  

  

 $id = $_GET['id'];


 $requet = "SELECT * FROM books where id = $id";
 $stmt = mysqli_query($conn,$requet);
 $row = mysqli_fetch_assoc($stmt);


// requet pour reviews

 $requet = "SELECT reviews.*, users.nom FROM reviews 
 INNER JOIN users
  ON reviews.user_id = users.id 
  WHERE  reviews.book_id = $id ";
 $prep = mysqli_query($conn, $requet);

  

 
?>    

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="navi.css">
     <link rel="stylesheet" href="detail.css">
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

    
     <?php
        if($row){ 
             $_SESSION["session_livres"] = $row['id'];
     ?>
     <form action="insertion_note" method="post">
           <div class="livres_block">
       <div class="cover_block">
        <img src="<?=$row["cover_path"]?>" alt="">
        <form action="notes.php" method = "post"></form>
         
    </div>
     </form>


    <div class="details">
        <div class="au_date">
        <h3><?=$row["titre"];?></h3>
        <span>Par <?=$row["auteur"];?></span><span class="span1">.</span><span>Paru <?= date( "d/m/20y",strtotime($row["created_at"]));?></span>
        </div>
        <p><?=$row["description"];?></p>
        <button>Ouvrir le livre</button>
    </div>
    <div class="ligne"></div>

      
    <form class = "form2" action="insertion_detaillivres.php" method ="post">
        <div class="form_comm">
       <textarea name="commentaire" ></textarea>
       <button type = "submit" name = "submit"><i class="arrow  fa-solid fa-circle-arrow-down" style="color: #a57f33;"></i></button>
     </div>
    </form>

    <div class="review_bg">
        <?php
            while( $res = mysqli_fetch_assoc($prep)){ 
        ?>
        <div class="comm_bg">

        <div class="commentaires">
            <p><img src="utilisateur.png" alt="">    <?=$res["commentaire"];?></p>
             <p class="uinfo"> <strong><?=$res["nom"]?></strong> le <?= date( "d/m/20y",strtotime($res["created_at"]))?> a <?=date("H:i", strtotime($res["created_at"]));?></p> 
        </div>
        </div>
        <?php
        } 
        ?> 
    </div>

    <?php
       }else{ 
    ?> 

      <?php
      echo "Livre non trouvé.";}
    ?> 

   <script src="lecture.js"></script>  
   </center>
</body>


</html>