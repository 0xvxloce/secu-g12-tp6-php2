<?php
// Slide 125 - Démarrage de la session
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne - TP6 PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-add-container">
        <h1>Ajouter une nouvelle personne</h1>
        
        <form action="addPerson.php" method="POST">
            <div style="margin: 30px 0; padding-left: 20px;">
                <!-- Champ Nom -->
                <div class="form-group-row">
                    <label for="nom" class="form-label-fixed">Nom:</label>
                    <input type="text" id="nom" name="nom" required class="form-input-standard">
                </div>
                
                <!-- Champ Prénom -->
                <div class="form-group-row">
                    <label for="prenom" class="form-label-fixed">Prénom:</label>
                    <input type="text" id="prenom" name="prenom" required class="form-input-standard">
                </div>
                
                <!-- Champ Points -->
                <div class="form-group-row">
                    <label for="points" class="form-label-fixed">Points:</label>
                    <input type="number" id="points" name="points" required min="0" class="form-input-standard">
                </div>
            </div>
            
            <div class="buttons-container-center">
                <input type="submit" value="Ajouter" class="btn-submit-add">
                <a href="index.php" class="btn-cancel-add">
                   Annuler
                </a>
            </div>
        </form>
    </div>
</body>
</html>