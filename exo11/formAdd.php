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

        <form action="addPerson.php" method="POST">
            <div class="form_group">
                <label class="form_label">Nom:</label>
                <!-- name="valNom" comme demandé dans le TP7 -->
                <input type="text" name="valNom" class="form_field" required>
            </div>
            <div class="form_group">
                <label class="form_label">Prénom:</label>
                <input type="text" name="valPrenom" class="form_field" required>
            </div>
            <div class="form_group">
                <label class="form_label">Points:</label>
                <input type="number" name="valPoints" class="form_field" required>
            </div>

            <div id="form_buttons">
                <button type="submit" class="btn-add">Ajouter</button>
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>