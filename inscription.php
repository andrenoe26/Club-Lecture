
    <?php
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    
//print_r($_POST)
  $nom = $_POST["nom"];
  $prenom = $_POST["prenom"];
  $email = $_POST["email"];
  $role = $_POST["role"];
  $mdp =$_POST["mot_de_passe"];
  // comment recupérer la date de la création ?

  if ( empty($nom) ||  empty($prenom) || empty($email)  || empty($mdp)){
    echo "Veuillez remplir tous les champs";
  };

   include "db.php";

   $mdphash = password_hash($mdp, PASSWORD_DEFAULT);

   $requet = "INSERT INTO users (nom,email,password_hash,role) values(?,?,?,?)";
   $preparation = mysqli_prepare($conn,$requet);

   mysqli_stmt_bind_param($preparation,"ssss",$nom,$email,$mdphash,$role);


   if (mysqli_stmt_execute($preparation)) {
   echo "Utilisateur crée avec succes";
    header("Location: connexion.php");
}else {
    echo "erreur :". msqli_error($conn);
}
};
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ajouter.css">
    <title>Document</title>
</head>
<body>
    <img class="logo" src="logo.png" alt="">
   <div class="logoback">
   </div>


<center>
  <div class="block">
        <h2>Inscription</h2>
    <form action="#" method="post">
    
     <input type="nom" name="nom" required placeholder="nom" required><br><br>

     <input type="prenom" name="prenom" required placeholder="prenom" required><br><br>

     <input type="email" name="email" required placeholder=" E-mail" required><br><br>
     
     <select name="role">
        <option value="" disabled selected>role</option>
        <option value="membre">Membre</option>
        <option value="moderateur">Modérateur</option>
     </select><br>
       
     <input type="password" name="mot_de_passe" required placeholder=" mot de passe" required><br><br>

     <div class="conditions">
         <input type="checkbox" name="conditions" class = "checkbox">
         <span> 
           j'accepte les conditions et politique
         </span>
     </div>
  
     <button type="submit" name="signin" class="btn">Créer un utilisateur</button>
    </form>
    </div>

    <p>Vous avez déja un compte ? <a href="connexion.php" ><span class="secondspan">connecter vous</span></a></p>
</center>
  
   
</body>
</html>
</body>
</html>