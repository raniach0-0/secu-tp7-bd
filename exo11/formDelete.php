<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="form_page">
        <h2>Supprimer une personne</h2>

        <!-- Formulaire POST vers deletePerson.php : la valeur arrivera dans $_POST['id'] (vu dans les slides 5 à 7 et 76) -->
        <form action="deletePerson.php" method="POST">

            <!-- Le name="id" est imposé par le TP (TP6 partie 2, slide 9) : c'est le N° de la ligne à supprimer -->
            <div class="form_group">
                <label class="form_label">ID:</label>
                <input type="number" name="id" min="1" class="form_field" required>
            </div>

            <div id="form_buttons">
                <!-- Bouton Supprimer : envoie le formulaire à deletePerson.php -->
                <button type="submit" class="btn-del">Supprimer</button>
                <!-- Bouton Annuler : retour à index.php sans rien envoyer -->
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>