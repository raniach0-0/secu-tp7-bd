<?php
// On recupere l'ID depuis l'URL
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) { die("Erreur : Aucun ID fourni."); }

// Connexion pour recuperer les infos actuelles
$conn = new mysqli('localhost', 'root', '', 'db_persons', 3306);
$stmt = $conn->prepare("SELECT * FROM person WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$person = $result->fetch_assoc();
$conn->close();

if (!$person) { die("Personne introuvable."); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="form_page">
        <h2>Modifier une personne</h2>

        <form action="updatePerson.php" method="POST">
            <!-- Champ caché pour l'ID -->
            <input type="hidden" name="id" value="<?php echo $person['id']; ?>">
            
            <div class="form_group">
                <label class="form_label">Nom:</label>
                <input type="text" name="valNom" class="form_field" value="<?php echo htmlspecialchars($person['nom']); ?>" required>
            </div>
            <div class="form_group">
                <label class="form_label">Prénom:</label>
                <input type="text" name="valPrenom" class="form_field" value="<?php echo htmlspecialchars($person['prenom']); ?>" required>
            </div>
            <div class="form_group">
                <label class="form_label">Points:</label>
                <input type="number" name="valPoints" class="form_field" value="<?php echo $person['points']; ?>" required>
            </div>

            <div id="form_buttons">
                <button type="submit" class="btn-edit">Modifier</button>
                <a class="btn-cancel" href="index.php">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>