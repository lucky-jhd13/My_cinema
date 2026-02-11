<?php
// backend/index.php - VERSION FINAL
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ON INCLUT TOUS LES CONTROLEURS
require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/RoomController.php';
require_once __DIR__ . '/controllers/ScreeningController.php'; // <--- Nouveau !

$action = $_GET['action'] ?? '';

switch ($action) {
    // --- FILMS ---
    case 'list_movies': (new MovieController())->list(); break;
    case 'create_movie': if($_SERVER['REQUEST_METHOD'] === 'POST') (new MovieController())->create(); break;
    case 'delete_movie': (new MovieController())->delete(); break;

    // --- SALLES ---
    case 'list_rooms': (new RoomController())->list(); break;
    case 'create_room': if($_SERVER['REQUEST_METHOD'] === 'POST') (new RoomController())->create(); break;
    case 'delete_room': (new RoomController())->delete(); break;

    // --- SEANCES (NOUVEAU) ---
    case 'list_screenings': 
        (new ScreeningController())->list(); 
        break;
    case 'create_screening': 
        if($_SERVER['REQUEST_METHOD'] === 'POST') (new ScreeningController())->create(); 
        break;
    case 'delete_screening': 
        (new ScreeningController())->delete(); 
        break;
        
    default:
        echo json_encode(["error" => "Action introuvable"]);
        break;
}
?>