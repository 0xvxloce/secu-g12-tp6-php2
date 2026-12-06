<?php 
// Slide 125 - Démarrage de la session
session_start();

// Calcul des statistiques - Slide 65
$totalPoints=0;
$nombrePersonnes =0;
//Verifier que le tableau existe sinon creer un tableau vide
if (isset($_SESSION['persons'])) {
    $persons = $_SESSION['persons'];
} else {
    $persons = [];
}


    $nombrePersonnes = count($persons);
    foreach($persons as $person){
        $totalPoints += $person['points'];
    }


// Préparation des données pour le JSON - Slide 132
$data =[
     'persons' => $persons,
    'lignes' => $nombrePersonnes,
    'points' => $totalPoints
];
//indiquer au navigateur que le contenu envoyé est du JSON
header('Content-Type: application/json');
//convertir $data en JSON
echo json_encode($data, JSON_PRETTY_PRINT);
?>