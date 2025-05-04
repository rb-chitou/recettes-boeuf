<?php
require_once __DIR__ . '/Database.php';

class Recette {
    public static function getLastRecettes($limit) {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("SELECT * FROM recettes ORDER BY date_creation DESC LIMIT ?");
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getRecetteById($id) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM recettes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
}


