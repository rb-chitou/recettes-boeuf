<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

$motCle = isset($_GET['q']) ? strtolower(trim($_GET['q'])) : '';

?>

<main>
    <h1>Résultats de recherche pour : "<?php echo htmlspecialchars($motCle); ?>"</h1>

    <?php
    if ($motCle) {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT * FROM recettes");
        $recettes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $resultats = [];

        foreach ($recettes as $recette) {
            // Normalisation simple : on transforme tout en minuscules et remplace œ par oe
            $titre = str_replace('œ', 'oe', strtolower($recette['titre']));
            $motCleNormalise = str_replace('œ', 'oe', $motCle);

            if (strpos($titre, $motCleNormalise) === 0) { // commence par
                $resultats[] = $recette;
            }
        }

        if ($resultats) {
            foreach ($resultats as $recette) {
                echo '<div class="recette">';
                echo '<h3>' . htmlspecialchars($recette['titre']) . '</h3>';
                echo '<img src="/assets/images/' . htmlspecialchars($recette['image']) . '" alt="" width="200">';
                echo '<p>' . htmlspecialchars($recette['description']) . '</p>';
                echo '<a href="/pages/detail_recette.php?id=' . $recette['id'] . '">Voir la recette</a>';
                echo '</div>';
            }
        } else {
            echo "<p>Aucune recette trouvée pour ce mot-clé.</p>";
        }
    } else {
        echo "<p>Veuillez entrer un mot-clé pour lancer la recherche.</p>";
    }
    ?>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
