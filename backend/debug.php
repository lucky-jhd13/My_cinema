<?php
// backend/debug.php

// 1. On force l'affichage de TOUTES les erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>🕵️‍♂️ Mode Détective Activé</h1>";

// TEST 1 : Le Modèle
echo "<strong>Étape 1 :</strong> Chargement du Modèle Room... ";
if (file_exists(__DIR__ . '/models/Room.php')) {
    require_once __DIR__ . '/models/Room.php';
    echo "<span style='color:green'>OK (Fichier trouvé)</span><br>";
    if (class_exists('Room')) {
        echo "--> La classe 'Room' existe bien inside.<br>";
    } else {
        echo "<span style='color:red'>ERREUR : Le fichier existe mais la classe 'Room' n'est pas dedans ! Vérifie le contenu de models/Room.php.</span><br>";
        exit;
    }
} else {
    echo "<span style='color:red'>ERREUR : Le fichier models/Room.php n'existe pas !</span><br>";
    exit;
}

echo "<br><strong>Étape 2 :</strong> Connexion à la Base de données... ";
try {
    require_once __DIR__ . '/config/database.php';
    $db = new Database();
    $conn = $db->getConnection();
    echo "<span style='color:green'>OK (Connexion réussie)</span><br>";
} catch (Exception $e) {
    echo "<span style='color:red'>ERREUR : " . $e->getMessage() . "</span><br>";
    exit;
}

echo "<br><strong>Étape 3 :</strong> Chargement du Repository... ";
if (file_exists(__DIR__ . '/repositories/RoomRepository.php')) {
    require_once __DIR__ . '/repositories/RoomRepository.php';
    echo "<span style='color:green'>OK (Fichier trouvé)</span><br>";
} else {
    echo "<span style='color:red'>ERREUR : Le fichier repositories/RoomRepository.php est introuvable ! Vérifie les majuscules.</span><br>";
    exit;
}

echo "<br><strong>Étape 4 :</strong> Tentative de récupération des salles... ";
try {
    $repo = new RoomRepository();
    $rooms = $repo->getAll();
    echo "<span style='color:green'>SUCCÈS !</span><br>";
    echo "Nombre de salles trouvées : " . count($rooms) . "<br>";
    echo "<pre>";
    print_r($rooms);
    echo "</pre>";
} catch (Exception $e) {
    echo "<span style='color:red'>CRASH : " . $e->getMessage() . "</span><br>";
}
?>