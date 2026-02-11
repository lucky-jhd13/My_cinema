<?php
require_once __DIR__ . '/../repositories/ScreeningRepository.php';

class ScreeningService {
    private $repository;

    public function __construct() {
        $this->repository = new ScreeningRepository();
    }

    public function createScreening($movie_id, $room_id, $start_time) {
        
        if ($this->repository->isRoomAvailable($room_id, $start_time) === false) {

            throw new Exception("Conflit : La salle est déjà occupée (Règle des 3h).");
        }

        return $this->repository->create($movie_id, $room_id, $start_time);
    }
    

    public function getAllScreenings() {
        return $this->repository->getAll();
    }

    public function deleteScreening($id) {
        return $this->repository->delete($id);
    }
}
?>