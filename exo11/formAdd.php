<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="form_page">
        <h2>Ajouter une personne</h2>

        <!-- Formulaire : envoie les données au serveur, vers la page addPerson.php, avec la méthode POST (vu dans les slides 5 à 7) -->
        <!-- Côté serveur, les valeurs arrivent dans la superglobale $_POST (vu dans le slide 76) -->
        <form action="addPerson.php" method="POST">

            <!-- Chaque name est imposé par le TP : nom, prenom, points (TP6 partie 2, slide 8). Il devient la clé dans $_POST -->
            <div class="form_group">
                <label class="form_label">Nom:</label>
                <input type="text" name="nom" class="form_field" required>
            </div>
            <div class="form_group">
                <label class="form_label">Prénom:</label>
                <input type="text" name="prenom" class="form_field" required>
            </div>
            <div class="form_group">
                <label class="form_label">Points:</label>
                <input type="number" name="points" class="form_field" required>
            </div>

            <div id="form_buttons">
                <!-- Bouton Ajouter : envoie le formulaire à addPerson.php -->
                <button type="submit" class="btn-add">Ajouter</button>
                <!-- Bouton Annuler : retour à index.php sans rien envoyer -->
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
