<?php
require_once __DIR__ . '/../includes/classes/Database.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare("DELETE FROM recettes WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: admin_recettes.php?message=supprimee");
    exit;
} else {
    header("Location: admin_recettes.php?message=erreur");
    exit;
}
