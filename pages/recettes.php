<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

$pdo = Database::getConnection();
$stmt = $pdo->query("SELECT * FROM recettes ORDER BY date_creation DESC");
$recettes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h1><?= htmlspecialchars($t['page']['recipes']['title']) ?></h1>

    <?php if ($recettes): ?>
        <?php foreach ($recettes as $recette): ?>
            <div class="recette">
                <h3><?= htmlspecialchars($recette['titre']) ?></h3>
                <img 
                  src="/assets/images/<?= htmlspecialchars($recette['image']) ?>" 
                  alt="<?= htmlspecialchars($recette['titre']) ?>" 
                  width="200"
                >
                <p><?= nl2br(htmlspecialchars($recette['description'])) ?></p>
                <a href="/pages/detail_recette.php?id=<?= $recette['id'] ?>">
                    <?= htmlspecialchars($t['page']['recipes']['view_recipe']) ?>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p><?= htmlspecialchars($t['page']['recipes']['no_recipes']) ?></p>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
