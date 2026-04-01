<?php
// check_user.php
header('Content-Type: application/json');

// On simule une base de données
$utilisateurs_existants = ['admin', 'alex', 'test', 'root'];

// On récupère le pseudo envoyé par le JS
$pseudo = $_GET['pseudo'] ?? '';

$disponible = !in_array(strtolower($pseudo), $utilisateurs_existants);

// On répond au format JSON pour que JS comprenne facilement
echo json_encode([
    'disponible' => $disponible,
    'message' => $disponible ? "Pseudo libre !" : "Déjà pris...",
    'timestamp' => date('H:i:s')
]);