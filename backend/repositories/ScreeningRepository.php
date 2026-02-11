<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Screening.php';

class ScreeningRepository {
    private $connection;

    public function __construct() {
        $db = new Database();
        $this->connection = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT 
                    s.id, s.start_time, s.movie_id, s.room_id,
                    m.title as movie_title, 
                    r.name as room_name
                FROM screenings s
                JOIN movies m ON s.movie_id = m.id
                JOIN rooms r ON s.room_id = r.id
                ORDER BY s.start_time ASC";
                
        $statement = $this->connection->prepare($sql);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Screening');
    }


    public function isRoomAvailable($room_id, $start_time) {

        $sql = "SELECT COUNT(*) FROM screenings 
                WHERE room_id = :room_id 
                AND ABS(TIMESTAMPDIFF(MINUTE, start_time, :start_time)) < 180";
        
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->execute();

        return $stmt->fetchColumn() == 0;
    }

    public function create($movie_id, $room_id, $start_time) {
        $sql = "INSERT INTO screenings (movie_id, room_id, start_time) VALUES (:movie_id, :room_id, :start_time)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':movie_id', $movie_id);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':start_time', $start_time);
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM screenings WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>