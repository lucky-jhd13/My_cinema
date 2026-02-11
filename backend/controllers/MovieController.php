<?php
require_once __DIR__ . '/../repositories/MovieRepository.php';

class MovieController {
    private $repository;

    public function __construct() {
        $this->repository = new MovieRepository();
    }

    public function list() {
        $movies = $this->repository->getAll();
        header('Content-Type: application/json');
        echo json_encode($movies);
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        if(
            !empty($data->title) &&
            !empty($data->duration) &&
            !empty($data->release_year)
        ){
            if($this->repository->create($data->title, $data->duration, $data->release_year, $data->genre, $data->director)){
                http_response_code(201);
                echo json_encode(["message" => "Film créé."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Erreur création."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Données incomplètes."]);
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            if ($this->repository->delete($id)) {
                http_response_code(200);
                echo json_encode(["message" => "Film supprimé."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Erreur suppression."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "ID manquant."]);
        }
    }
}
?>