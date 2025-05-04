<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Recette.php';

// Vérifie si un ID est fourni dans l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo '<p>' . htmlspecialchars($t['detail']['not_found']) . '</p>';
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}

$id = (int) $_GET['id'];
$recette = Recette::getRecetteById($id);

if (!$recette) {
    echo '<p>' . htmlspecialchars($t['detail']['does_not_exist']) . '</p>';
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}
?>

<main>
    <h1><?= htmlspecialchars($recette['titre']) ?></h1>

    <?php if ($recette['image']): ?>
        <img 
            src="/assets/images/<?= htmlspecialchars($recette['image']) ?>" 
            alt="<?= htmlspecialchars($recette['titre']) ?>" 
            style="max-width: 400px; border-radius: 8px;"
        >
    <?php endif; ?>

    <h2><?= htmlspecialchars($t['detail']['ingredients']) ?></h2>
    <p><?= nl2br(htmlspecialchars($recette['ingredients'])) ?></p>

    <h2><?= htmlspecialchars($t['detail']['instructions']) ?></h2>
    <p><?= nl2br(htmlspecialchars($recette['instructions'])) ?></p>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
