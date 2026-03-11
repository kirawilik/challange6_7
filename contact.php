<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
if(isset($_POST["name"])){
    if(!empty($_POST["name"])){
        echo "bonjour:".$_POST["name"]."!!!";
    }
    else{
        echo "svp oubligatoire remplaire la formule";
    }
}
else 
    echo"n'existe pas!!!!";

if(isset($_POST["email"])){
     if(str_contains($_POST["email"],"@"))
      $messageEmail="valide";
    else
         $messageEmail="invalide ajouter @ ";
}
?>
   
<form method="POST"  class="contact-form">
  <h1>----------CONTACT----------</h1>

  <label for="name">Nom</label>
  <input type="text" id="name" name="name" placeholder="Entrez votre nom" >
  <br><br>

  <label for="email">Email</label>
  <input type="text" id="email" name="email" placeholder="Entrez votre email" >
  <?php echo $messageEmail; ?>
<br><br>
  <label for="message">Message</label>
  <textarea id="message" name="message" rows="5" placeholder="Entrez votre message" ></textarea>
<br>
<br>
  <input type="submit" value="Envoyer">
</form>
 

    
</body>
</html>