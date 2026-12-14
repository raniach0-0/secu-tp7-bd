<?php
// On recupere l'ID depuis l'URL
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) { die("Erreur : Aucun ID fourni."); }
?>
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

        <!-- Formulaire POST vers deletePerson.php -->
        <form action="deletePerson.php" method="POST">
            <p>Voulez-vous vraiment supprimer la personne N° <?php echo htmlspecialchars($id); ?> ?</p>
            
            <!-- On passe l'ID en champ caché -->
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

            <div id="form_buttons">
                <button type="submit" class="btn-del">Supprimer</button>
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>