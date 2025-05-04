<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/classes/Recette.php';

// Récupérer les 3 dernières recettes (la classe Recette gère déjà la langue)
$recettes = Recette::getLastRecettes(3);
?>

<main>
    <!-- Titre et texte de bienvenue -->
    <h1><?= htmlspecialchars($t['index']['welcome_title']) ?></h1>
    <p><?= htmlspecialchars($t['index']['welcome_text']) ?></p>

    <!-- Section des dernières recettes -->
    <section class="recettes">
        <h2><?= htmlspecialchars($t['index']['last_recipes']) ?></h2>
        <div id="recettes-list">
            <?php foreach ($recettes as $recette): ?>
                <div class="recette">
                    <img 
                        src="/assets/images/<?= htmlspecialchars($recette['image']) ?>"
                        alt="<?= htmlspecialchars($recette['titre']) ?>"
                    >
                    <h3><?= htmlspecialchars($recette['titre']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($recette['description'])) ?></p>
                    
                    <p>
                      <a 
                        href="/pages/detail_recette.php?id=<?= $recette['id'] ?>"
                        class="detail-link"
                      >
                        <?= htmlspecialchars($t['page']['recipes']['view_recipe']) ?>
                      </a>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="recettes.php">…</a>
        <button id="voirPlus"><?= htmlspecialchars($t['index']['see_more']) ?></button>

        
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
