
<?php
session_start();
if(!isset($_SESSION["session_users"])){
 header("Location: connexion.php");
    exit;
 };
    

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
   $lieu = $_POST["lieu"];
   $livres = $_POST["book_id"];
   $titre = $_POST["titre"];
   $liens = $_POST["liens"];
   $date_heure = $_POST["date"] . " ". $_POST["heure"];
   $descript = $_POST["description"];
   
   // var_dump($_POST);
    //var_dump($date_heure);
   if (empty($lieu || $livres || $titre || $date_heure)){
      echo "Veuillez remplir tous les champs";
      exit;
   };

    
   include "db.php";   


 $requet = "INSERT INTO sessions (book_id,titre,date_heure,lien,lieu,description) values(?,?,?,?,?,?)";

 $preparation = mysqli_prepare($conn,$requet);

 mysqli_stmt_bind_param($preparation,"isssss",$livres,$titre,$date_heure,$liens,$lieu,$descript);

    if (mysqli_stmt_execute($preparation)) {
     echo "session crée avec succes";
    header("Location: session_evenement.php");
}else {
    echo "erreur :". msqli_error($conn);
};
 
 };
 
?>    