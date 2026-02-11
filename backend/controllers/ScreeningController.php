<?php

require_once __DIR__ . '/../services/ScreeningService.php';

class ScreeningController {
    private $service; 

    public function __construct() {
        $this->service = new ScreeningService();
    }

    public function list() {
        $screenings = $this->service->getAllScreenings(); // On passe par le service
        header('Content-Type: application/json');
        echo json_encode($screenings);
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->movie_id) && !empty($data->room_id) && !empty($data->start_time)) {
            
            try {
                $this->service->createScreening($data->movie_id, $data->room_id, $data->start_time);
                
                http_response_code(201);
                echo json_encode(["message" => "Séance créée avec succès."]);

            } catch (Exception $e) {

                http_response_code(409); 
                echo json_encode(["message" => $e->getMessage()]);
            }

        } else {
            http_response_code(400);
            echo json_encode(["message" => "Données incomplètes."]);
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id && $this->service->deleteScreening($id)) {
            http_response_code(200);
            echo json_encode(["message" => "Supprimé."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Erreur."]);
        }
    }
}
?>