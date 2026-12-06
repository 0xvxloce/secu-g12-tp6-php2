<!DOCTYPE html>
<?php
// Démarrage de la session pour conserver les données entre les pages - Slide 125

session_start();

// Initialisation du tableau des personnes s'il n'existe pas - Slide 125
if (!isset($_SESSION['persons'])) {

    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15]
    ];
}
// on recupere la variable superglobale dans une variable globale au lieu de travailler avec directement
$persons = $_SESSION['persons'];

// calculer le nombre de lignes avec count() - Slide 65
$lignes = count($persons);

// calculer le nombre total des points avec une boucle foreach - Slide 69
$points = 0;
foreach ($persons as $person) {
    $points = $points + $person['points'];
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Tableau De Personnes</title>
</head>

<body>
    <main>
        <table border=1>
            <thead class="tabhead">
                <tr>
                    <th class="col_number">N</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prenom</th>
                    <th class="col_number">Points</th>
                    <th class="col_chkbox">Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                foreach ($persons as $person) {
                    echo "<tr class=\"row\"><td class=\"col_number\">" . $i . "</td><td class=\"col_text\">" . $person['nom'] . "</td><td class=\"col_text\">" . $person['prenom'] . "</td><td class=\"col_number\">" . $person['points'] . "</td><td class=\"col_chkbox\"><input type =\"checkbox\"></tr>";
                    $i += 1;
                }



                ?>




            </tbody>
        </table>
    </main>

</body>

</html>