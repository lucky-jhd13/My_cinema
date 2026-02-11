<?php
// backend/setup.php

// Configuration pour MAMP (Mac)
$host = "localhost";
$rootUser = "root";
$rootPass = "root"; // MAMP demande "root" par défaut
$port = 8889;       // Port MySQL standard de MAMP

try {
    // 1. On se connecte à MySQL (sans choisir de base pour l'instant)
    $pdo = new PDO("mysql:host=$host;port=$port", $rootUser, $rootPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connexion au serveur MySQL réussie.<br>";

    // 2. Création de la base de données
    $pdo->exec("CREATE DATABASE IF NOT EXISTS my_cinema DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de données 'my_cinema' créée (ou déjà existante).<br>";

    // 3. On sélectionne la base
    $pdo->exec("USE my_cinema");

    // 4. Création de la table Movies
    $sqlMovies = "CREATE TABLE IF NOT EXISTS movies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        duration INT NOT NULL,
        release_year INT NOT NULL,
        genre VARCHAR(255),
        director VARCHAR(255),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlMovies);
    echo "✅ Table 'movies' créée.<br>";

    // 5. Création de la table Rooms
    $sqlRooms = "CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        capacity INT NOT NULL,
        type VARCHAR(255),
        active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sqlRooms);
    echo "✅ Table 'rooms' créée.<br>";

    // 6. Création de la table Screenings
    $sqlScreenings = "CREATE TABLE IF NOT EXISTS screenings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        movie_id INT NOT NULL,
        room_id INT NOT NULL,
        start_time DATETIME NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE,
        FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
    )";
    $pdo->exec($sqlScreenings);
    echo "✅ Table 'screenings' créée.<br>";

    // 7. On ajoute un film pour tester (si la table est vide)
    $check = $pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();
    if ($check == 0) {
        $pdo->exec("INSERT INTO movies (title, duration, release_year, genre, director) VALUES ('Avatar', 162, 2009, 'Science Fiction', 'James Cameron')");
        echo "✅ Un film de test (Avatar) a été ajouté.<br>";
    } else {
        echo "ℹ️ La table contient déjà des films.<br>";
    }

    echo "<hr>🎉 <b>Succès ! Tout est installé. Tu peux supprimer ce fichier setup.php</b>";

} catch (PDOException $e) {
    echo "❌ <b>Erreur :</b> " . $e->getMessage();
}
?>