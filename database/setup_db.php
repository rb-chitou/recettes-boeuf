<?php
require_once __DIR__ . '/../includes/classes/Database.php';

$pdo = Database::getConnection();

// Crée la table si elle n'existe pas
$sql = "CREATE TABLE IF NOT EXISTS recettes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    description TEXT NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    image TEXT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$pdo->exec($sql);
echo "✅ Table 'recettes' vérifiée ou créée avec succès.<br>";

// Supprime les anciennes recettes
$pdo->exec("DELETE FROM recettes");

// Insère les deux recettes longues
$stmt = $pdo->prepare("
    INSERT INTO recettes (titre, description, ingredients, instructions, image)
    VALUES (?, ?, ?, ?, ?)
");

$recettes = [
    [
        'Bœuf Bourguignon',
        'Un grand classique mijoté au vin rouge, aux carottes et aux lardons.',
        "- 1,5 kg de bœuf à braiser
- 3 carottes
- 2 oignons
- 2 gousses d’ail
- 150 g de lardons
- 75 cl de vin rouge
- 30 cl de bouillon
- 250 g de champignons
- 1 bouquet garni
- 2 c. à soupe de farine
- Sel, poivre, huile",
        "1. Faites revenir la viande.
2. Ajoutez lardons, oignons, carottes, farine.
3. Ajoutez vin, bouillon, ail, bouquet garni.
4. Mijotez 3h, ajoutez les champignons à la fin.",
        'boeuf.jpg'
    ],
    [
        'Steak sauce poivre',
        'Un steak tendre avec une sauce poivre crémeuse, à servir bien chaud.',
        "- 2 steaks de bœuf
- Poivre noir concassé
- Beurre, huile
- 20 cl de crème fraîche
- Cognac ou bouillon
- Sel",
        "1. Salez les steaks, poivrez.
2. Faites cuire dans beurre/huile.
3. Déglacez avec cognac, ajoutez crème.
4. Laissez réduire, nappez le steak.",
        'steak.jpg'
    ]
];

foreach ($recettes as $recette) {
    $stmt->execute($recette);
}

echo "✅ Deux recettes insérées avec succès.<br>";

$pdo->exec("
    CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        email TEXT NOT NULL,
        message TEXT NOT NULL,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");
echo "✅ Table 'messages' créée avec succès.<br>";

