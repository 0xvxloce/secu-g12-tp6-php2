<?php
// Slide 125 - Démarrage de la session
session_start();

// Initialisation du tableau si non existant
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne - TP6 PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-delete-container">
        <form action="deletePerson.php" method="POST">
            <div class="form-center-group">
                <label for="id" class="form-label-large">ID:</label>
                <input type="text" id="id" name="id" required class="form-input-large">
            </div>
            <div class="buttons-container-center">
                <input type="submit" value="Supprimer" class="btn-submit-add">
                <a href="index.php" class="btn-cancel-add">
                   Annuler
                </a>
            </div>
        </form>
    </div>
</body>
</html>