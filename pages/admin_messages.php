<?php
// pages/admin_messages.php
session_start();

// Si l’admin n’est pas connecté, on redirige vers la page de login
if (empty($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

// Récupération des messages
$pdo = Database::getConnection();
$stmt = $pdo->query("SELECT * FROM messages ORDER BY date_creation DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h1><?= htmlspecialchars($t['admin_messages']['title']) ?></h1>

    <?php if (count($messages) === 0): ?>
        <p><?= htmlspecialchars($t['admin_messages']['no_message']) ?></p>
    <?php else: ?>
        <table>
            <tr>
                <th><?= htmlspecialchars($t['admin_messages']['id']) ?></th>
                <th><?= htmlspecialchars($t['admin_messages']['name']) ?></th>
                <th><?= htmlspecialchars($t['admin_messages']['email']) ?></th>
                <th><?= htmlspecialchars($t['admin_messages']['message']) ?></th>
                <th><?= htmlspecialchars($t['admin_messages']['date']) ?></th>
            </tr>
            <?php foreach ($messages as $msg): ?>
                <tr>
                    <td><?= $msg['id'] ?></td>
                    <td><?= htmlspecialchars($msg['nom']) ?></td>
                    <td><?= htmlspecialchars($msg['email']) ?></td>
                    <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                    <td><?= $msg['date_creation'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p>
        <a href="admin_recettes.php">
            <?= htmlspecialchars($t['admin_messages']['back']) ?>
        </a>
    </p>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
