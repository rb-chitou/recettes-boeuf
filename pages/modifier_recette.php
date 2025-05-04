<?php
session_start();
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

// $t est déjà chargé dans header.php via include
$pdo = Database::getConnection();

if (!isset($_GET['id'])) {
    echo '<p style="color:red;">' . htmlspecialchars($t['page']['modify']['no_id']) . '</p>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$id = (int)$_GET['id'];
// Récupérer
$stmt = $pdo->prepare("SELECT * FROM recettes WHERE id = ?");
$stmt->execute([$id]);
$recette = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$recette) {
    echo '<p style="color:red;">' . htmlspecialchars($t['page']['modify']['not_found']) . '</p>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// Traitement du POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre']);
    $description  = trim($_POST['description']);
    $ingredients  = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);

    $update = $pdo->prepare("
        UPDATE recettes 
           SET titre       = ?,
               description = ?, 
               ingredients = ?, 
               instructions= ?
         WHERE id = ?
    ");
    $update->execute([$titre, $description, $ingredients, $instructions, $id]);

    header("Location: admin_recettes.php?message=modifiee");
    exit;
}
?>

<main>
    <h1>
      <?= sprintf(
            htmlspecialchars($t['page']['modify']['title']),
            htmlspecialchars($recette['titre'])
         ) ?>
    </h1>

    <form method="POST">
        <label for="titre"><?= htmlspecialchars($t['page']['modify']['label_title']) ?></label>
        <input
          type="text"
          id="titre"
          name="titre"
          value="<?= htmlspecialchars($recette['titre']) ?>"
          required
        >

        <label for="description"><?= htmlspecialchars($t['page']['modify']['label_description']) ?></label>
        <textarea
          id="description"
          name="description"
          rows="2"
          required
        ><?= htmlspecialchars($recette['description']) ?></textarea>

        <label for="ingredients"><?= htmlspecialchars($t['page']['modify']['label_ingredients']) ?></label>
        <textarea
          id="ingredients"
          name="ingredients"
          rows="5"
          required
        ><?= htmlspecialchars($recette['ingredients']) ?></textarea>

        <label for="instructions"><?= htmlspecialchars($t['page']['modify']['label_instructions']) ?></label>
        <textarea
          id="instructions"
          name="instructions"
          rows="6"
          required
        ><?= htmlspecialchars($recette['instructions']) ?></textarea>

        <button type="submit">
          <?= htmlspecialchars($t['page']['modify']['save']) ?>
        </button>
    </form>

    <p style="text-align:center; margin-top:20px;">
      <a href="admin_recettes.php">
        <?= htmlspecialchars($t['page']['modify']['back']) ?>
      </a>
    </p>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
