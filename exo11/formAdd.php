<!DOCTYPE html>
<html lang = "fr">
  <head>
    <meta charset = "UTF-8">
    <title> Formulaire d'insertion</title>
  </head>
  <body>
<!-- DEBUT DU FORMULAIRE -->
 <form action="addPerson.php" method="POST">
<!-- champ Nom -->
 <label for="form_nom">Nom :</label>
 <input type="text" name="valNom" id="form_nom" >
 <br><br>
<!-- champ prenom -->
 <label for="form_prenom">Prénom: </label>
 <input type="text" name="valPrenom" id="form_Prenom" >
 <br><br>
<!-- champ points -->
 <label for="form_points">Points: </label>
 <input type="numbeer" name="valPoints" id="form_points" >
 <br><br>
<!-- Bouton de soumission -->
 <input type="submit" value="Insérer">
  </form>
  </body>
</html>