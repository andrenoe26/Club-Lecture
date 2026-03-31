<?php
session_start();
if(!isset($_SESSION["session_users"]) && $_SESSION["session_role"] !== "administrateur") {
    header("Location: connexion.php");
    exit;
}


 include "db.php";

$requete = "SELECT * FROM users ";

$prepare = mysqli_query($conn , $requete);

$result = mysqli_fetch_all($prepare, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="navi.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Gestion User</title>
</head>
<body>
   
    <center class="center">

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
                    <li><a href="#" class="btn"> <i class="fa-solid fa-gear"></i>Options</a></li>
                    <li><a href="deconn.php" class="btn"> <i class="fa-solid fa-arrow-right-from-bracket"></i>Quitter</a></li>
            </ul>
        </a>
       
    </nav>
  </header>
 <?php if ($_SESSION["session_role"] !== "administrateur"){?>
  <span>vous n'etes pas autorisé à accéder à la gestion des utilisateurs</span>
   <?php
     };
    ?>
  <h4>List des utilisateurs.</h4>
 

     <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Statut</th>
                <th>Gestion</th>
                <th>Inscrit</th>

            <tr>
        </thead>
        <tbody>
           <?php
            foreach($result as $key => $value){ 
            ?>
          <tr>
                
               
                <td><?= $value["nom"] ;?></td>
                <td><?=$value["email"];?></td>
                <td><?=$value["statut"];?></td>
               
                <td>
                  <a class="modif" href= "modifier.php?id=<?= $value["id"] ?>"><i class="fa-solid fa-pen-to-square"></i></a>
                    <!-- tu passe l'action et le param id de la ligne dans l'url -->
                   <a class="supp" href ="delet.php?action=delete&id=<?= $value["id"] ?>"onclick="return confirm('supprimer ?')"><i class="fa-solid fa-trash-can"></i></a> 
                   <a class="ajouter" href="client.php?id=<?= $value["id"] ?>"><i class="fa-solid fa-eye"></i></a>
                </td>
                <td><?=
                date( "d-m-y",
                    strtotime($value["created_at"]));
                    ?></td>
             <?php
             };
            ?> 
            <tr>   
        </tbody>
    </table>

    <script src="lecture.js"></script> 
</center>
</body>
</body>
</html>