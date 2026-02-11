<?php
// backend/check.php

// On affiche toutes les erreurs
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/config/database.php';

echo "<h1>🔍 Inspection de la Base de Données</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();

    // 1. On regarde ce qu'il y a dans la table
    $stmt = $conn->query("SELECT * FROM rooms");
    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>État actuel :</h3>";
    if (count($rooms) > 0) {
        echo "✅ <b>VICTOIRE !</b> Il y a " . count($rooms) . " salle(s) dans la base de données.<br>";
        echo "<pre style='background:#eee; padding:10px;'>";
        print_r($rooms);
        echo "</pre>";
        echo "👉 Si tu vois ça ici mais pas sur ton site, c'est ton fichier <b>frontend/app.js</b> ou <b>index.php</b> qui a un problème.";
    } else {
        echo "❌ <b>VIDE !</b> La table 'rooms' est vide. L'ajout via le site ne marche pas.";
        
        // 2. Tentative d'ajout manuel
        echo "<br><hr><br>🛠 <b>Tentative d'ajout forcé par PHP...</b><br>";
        $sql = "INSERT INTO rooms (name, capacity, type) VALUES ('Salle Test PHP', 200, 'IMAX')";
        $conn->exec($sql);
        echo "✅ Une salle de test a été insérée directement via ce script.<br>";
        echo "👉 <b>Actualise cette page</b> pour voir si elle apparaît maintenant dans la liste ci-dessus.";
    }

} catch (Exception $e) {
    echo "⛔️ <b>ERREUR CRITIQUE :</b> " . $e->getMessage();
}
?>