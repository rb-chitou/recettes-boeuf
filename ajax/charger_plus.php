<?php
require_once __DIR__ . '/../includes/classes/Recette.php';

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

$pdo = \Database::getConnection();
$stmt = $pdo->prepare("SELECT * FROM recettes ORDER BY date_creation DESC LIMIT 3 OFFSET ?");
$stmt->bindParam(1, $offset, PDO::PARAM_INT);
$stmt->execute();
$recettes = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($recettes as $recette): ?>
    <div class="recette">
        <h3><?php echo htmlspecialchars($recette['titre']); ?></h3>
        <img src="/assets/images/<?php echo htmlspecialchars($recette['image']); ?>" alt="" width="200">
        <p><?php echo htmlspecialchars($recette['description']); ?></p>
        <a href="/pages/detail_recette.php?id=<?php echo $recette['id']; ?>">Voir la recette</a>
    </div>
<?php endforeach; ?>
