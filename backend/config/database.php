<?php

class Database {
    private $host = "localhost";
    private $db_name = "my_cinema";
    private $username = "root";
    private $password = "root"; // Sur MAMP Mac, le mot de passe est "root"
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";port=8889;dbname=" . $this->db_name . ";charset=utf8mb4";

            
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Erreur de connexion : " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>