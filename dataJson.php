<?php
// Slide 125 - Démarrage de la session
session_start();

//Verifier que le tableau existe sinon creer un tableau vide
if (isset($_SESSION['persons'])) {
    $persons = $_SESSION['persons'];
} else {
    $persons = [];
}
// Calcul des statistiques - Slide 65 et 69
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}

// Préparation et encodage JSON - Slide 132
$data = ['data' => $persons, 'lignes' => $lignes, 'points' => $points];
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-add-container">
        <pre><?php echo htmlspecialchars($json); ?></pre>
        <div class="buttons-container-center">
            <a href="index.php" class="btn-cancel-add">Retour</a>
        </div>
    </div>
</body>
</html>