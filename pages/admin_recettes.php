<?php
session_start();

// Redirection si non-admin
if (empty($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

$pdo = Database::getConnection();
$stmt = $pdo->query("SELECT * FROM recettes ORDER BY date_creation DESC");
$recettes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h1><?= htmlspecialchars($t['admin_recipes']['title']) ?></h1>

    <!-- Messages de confirmation / erreur -->
    <?php if (isset($_GET['message'])): ?>
        <?php if ($_GET['message'] === 'supprimee'): ?>
            <p style="color: green;"><?= htmlspecialchars($t['admin_recipes']['deleted_ok']) ?></p>
        <?php elseif ($_GET['message'] === 'modifiee'): ?>
            <p style="color: green;"><?= htmlspecialchars($t['admin_recipes']['updated_ok']) ?></p>
        <?php else: ?>
            <p style="color: red;"><?= htmlspecialchars($t['admin_recipes']['error']) ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <table>
        <tr>
            <th><?= htmlspecialchars($t['admin_recipes']['id']) ?></th>
            <th><?= htmlspecialchars($t['admin_recipes']['title_col']) ?></th>
            <th><?= htmlspecialchars($t['admin_recipes']['created_at']) ?></th>
            <th><?= htmlspecialchars($t['admin_recipes']['actions']) ?></th>
        </tr>
        <?php foreach ($recettes as $recette): ?>
            <tr>
                <td><?= $recette['id'] ?></td>
                <td><?= htmlspecialchars($recette['titre']) ?></td>
                <td><?= $recette['date_creation'] ?></td>
                <td>
                    <a href="modifier_recette.php?id=<?= $recette['id'] ?>">
                        <?= htmlspecialchars($t['admin_recipes']['edit']) ?>
                    </a>
                    |
                    <a href="supprimer_recette.php?id=<?= $recette['id'] ?>"
                       onclick="return confirm('<?= htmlspecialchars($t['admin_recipes']['error']) ?>');">
                        <?= htmlspecialchars($t['admin_recipes']['delete']) ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="../index.php"><?= htmlspecialchars($t['admin_recipes']['back']) ?></a></p>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
