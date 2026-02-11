<?php


require_once __DIR__ . '/../repositories/RoomRepository.php';

class RoomController {
    private $repository;

    public function __construct() {
        $this->repository = new RoomRepository();
    }

    public function list() {
        $rooms = $this->repository->getAll();
        header('Content-Type: application/json');
        echo json_encode($rooms);
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"));
        

        if (!empty($data->name) && !empty($data->capacity)) {
            $type = isset($data->type) ? $data->type : 'Standard';
            
            if ($this->repository->create($data->name, $data->capacity, $type)) {
                http_response_code(201);
                echo json_encode(["message" => "Salle créée."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Erreur lors de la création."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Nom et Capacité requis."]);
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id && $this->repository->delete($id)) {
            http_response_code(200);
            echo json_encode(["message" => "Salle supprimée."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "Erreur lors de la suppression."]);
        }
    }
}
?>