<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Movie.php';

class MovieRepository {
    private $connection;

    public function __construct() {
        $db = new Database();
        $this->connection = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT * FROM movies";
        $statement = $this->connection->prepare($sql);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_CLASS, 'Movie');
    }

    public function create($title, $duration, $release_year, $genre, $director) {
        $query = "INSERT INTO movies (title, duration, release_year, genre, director) 
                  VALUES (:title, :duration, :release_year, :genre, :director)";
        $statement = $this->connection->prepare($query);
        $statement->bindParam(':title', $title);
        $statement->bindParam(':duration', $duration);
        $statement->bindParam(':release_year', $release_year);
        $statement->bindParam(':genre', $genre);
        $statement->bindParam(':director', $director);
        return $statement->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM movies WHERE id = :id";
        $statement = $this->connection->prepare($query);
        $statement->bindParam(':id', $id);
        return $statement->execute();
    }
}
?>