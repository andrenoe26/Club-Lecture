
<?php
session_start();
if(!isset($_SESSION["session_users"])){
 header("Location: connexion.php");
    exit;
 };
   

 include "db.php";

var_dump($_GET['id']);

$idlivres = $_GET['id'];


    if ($_SERVER["REQUEST_METHOD"] === "POST") {
   $idlivres =  $_SESSION["session_livres"];
   $iduser = $_SESSION["session_users"] ;
   $commentaire = $_POST["commentaire"];

    include "db.php"; 
/*
 $requet2 = "INSERT INTO reviews (book_id,user_id,note) values(?,?,?)";
 $preparation2 = mysqli_prepare($conn,$requet2);
 mysqli_stmt_bind_param($preparation2,"iii",$idlivres,$iduser,$note);
*/

 $requet = "INSERT INTO reviews (book_id,user_id,commentaire) values(?,?,?)";
 $preparation = mysqli_prepare($conn,$requet);
 mysqli_stmt_bind_param($preparation,"iis",$idlivres,$iduser,$commentaire);

 


    if (mysqli_stmt_execute($preparation) ){
     echo "succes";
   header("Location: details_livres.php?id=" . $idlivres);
   header("Location: detail_livres_client.php?id=" . $idlivres);
   exit();
}else {
    echo "erreur :". msqli_error($conn);
};
    };

      



 
?>    