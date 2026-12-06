<?php
// Slide 125 - Démarrage de la session
session_start();

// Vérifier si le tableau persons existe
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [];
}

// Récupérer l'ID à supprimer (Slide 86)
$id = intval($_POST['id']);

// Vérifier que l'ID existe dans le tableau (Slide 70)
if ($id > 0 && isset($_SESSION['persons'][$id - 1])) {

    unset($_SESSION['persons'][$id - 1]);

    // Réindexer le tableau
    $_SESSION['persons'] = array_values($_SESSION['persons']);

    // Redirection vers la page principale (Slide 8)
    header('Location: index.php');
    exit;

} else {

    // ID invalide : on affiche une fenêtre d'alerte JavaScript,
    echo "<script>
            alert('Erreur : l\'ID " . $id . " n\'existe pas.');
            window.location.href = 'formDelete.php';
          </script>";
    exit;
}
?>
