<?php


require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Room.php';

class RoomRepository {
    private $connection;

    public function __construct() {
        $db = new Database();
        $this->connection = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM rooms";
        $statement = $this->connection->prepare($sql);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Room');
    }

    public function create($name, $capacity, $type) {
        $sql = "INSERT INTO rooms (name, capacity, type) VALUES (:name, :capacity, :type)";
        $statement = $this->connection->prepare($sql);
        $statement->bindParam(':name', $name);
        $statement->bindParam(':capacity', $capacity);
        $statement->bindParam(':type', $type);
        return $statement->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM rooms WHERE id = :id";
        $statement = $this->connection->prepare($sql);
        $statement->bindParam(':id', $id);
        return $statement->execute();
    }
}
?>