
<?php
session_start();
if(!isset($_SESSION["session_users"])){
 header("Location: connexion.php");
    exit;
 };
   

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST["titre"];
   $auteur = $_POST["auteur"];
   $description = $_POST["desc"];
   $pagetotal = $_POST["page"];
   $createdby = $_SESSION["session_role"];

    if (!isset($_FILES['cover'])) {
        die("Aucun fichier envoyé");
    }

    $file = $_FILES['cover'];

    if ($file['error'] != 0) {
        die("Erreur upload");
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        die("Fichier trop lourd");
    }

      $mime = mime_content_type($file['tmp_name']);

      // On crée une liste (tableau) des formats autorisés
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

    // On vérifie si le fichier est dans la liste
    if (!in_array($mime, $allowedMimeTypes)){
    die("Erreur : Seuls les formats JPG, PNG et WEBP sont acceptés pour la couverture.");
    };
    


    $filename = $_FILES['cover']['name'];
    $newName = time() . '_' . $filename;
    $destination = 'upload/' . $newName;

    if (move_uploaded_file($_FILES['cover']['tmp_name'], $destination)) {
       include "db.php";   


 $requet = "INSERT INTO books (titre,auteur,description,cover_path,page_total,created_by) values(?,?,?,?,?,?)";

 $preparation = mysqli_prepare($conn,$requet);

 mysqli_stmt_bind_param($preparation,"ssssis",$titre,$auteur,$description,$destination,$pagetotal,$createdby);

    if (mysqli_stmt_execute($preparation)) {
     echo "livres ajouté avec succes";
    header("Location: gestion_livres.php");
}else {
    echo "erreur :". msqli_error($conn);
};
 
 };
    };
 
?>    