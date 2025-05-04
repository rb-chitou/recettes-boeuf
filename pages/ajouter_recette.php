<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

$message = '';

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre        = trim($_POST['titre']);
    $description  = trim($_POST['description']);
    $ingredients  = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $image        = trim($_POST['image']); // nom de fichier image

    // Validation côté serveur
    if ($titre && $description && $ingredients && $instructions) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO recettes 
                (titre, description, ingredients, instructions, image)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$titre, $description, $ingredients, $instructions, $image]);
        $message = $t['page']['add']['success'];
    } else {
        $message = $t['page']['add']['error'];
    }
}
?>

<main>
    <h1><?= htmlspecialchars($t['page']['add']['title']) ?></h1>

    <?php if ($message): ?>
        <p style="font-weight: bold;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form id="formRecette" method="POST" onsubmit="return validerFormulaire();">
        <label><?= htmlspecialchars($t['create']['form']['thumbnail']) ?></label><br>
        <input type="text" name="image"><br><br>

        <label><?= htmlspecialchars($t['create']['form']['title']) ?></label><br>
        <input type="text" name="titre" required><br><br>

        <label><?= htmlspecialchars($t['create']['form']['description']) ?></label><br>
        <textarea name="description" rows="2" required></textarea><br><br>

        <label><?= htmlspecialchars($t['create']['form']['ingredients']) ?></label><br>
        <textarea name="ingredients" rows="5" required></textarea><br><br>

        <label><?= htmlspecialchars($t['create']['form']['instructions']) ?></label><br>
        <textarea name="instructions" rows="6" required></textarea><br><br>

        <button type="submit"><?= htmlspecialchars($t['core']['save']) ?></button>
    </form>
</main>

<script>
// Validation JavaScript
function validerFormulaire() {
    const f = document.getElementById('formRecette');
    if (!f.titre.value.trim() ||
        !f.description.value.trim() ||
        !f.ingredients.value.trim() ||
        !f.instructions.value.trim()
    ) {
        alert("<?= htmlspecialchars($t['page']['add']['error']) ?>");
        return false;
    }
    return true;
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
