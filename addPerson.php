<?php
// Slide 125 - Démarrage de la session
session_start();

// Vérifier si la session  existe
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [];
}

// Récupérer les données du formulaire (Slide 86-87)
$nom = trim($_POST['nom']);
$prenom = trim($_POST['prenom']);
$points = intval($_POST['points']);

// Valider les données
if (!empty($nom) && !empty($prenom) && $points >= 0 ) {
    // Ajouter la nouvelle personne (Slide 63)
    $_SESSION['persons'][] = [
        'nom' => $nom,
        'prenom' => $prenom,
        'points' => $points
    ];
}

// Redirection vers la page principale (Slide 8)
header('Location: index.php');
exit;
?>