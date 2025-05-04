<?php
// pages/login.php
session_start();

// Traitement du formulaire
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Identifiants admin simples (à sécuriser en prod)
    $adminUsername = 'admin';
    $adminPassword = 'monadmin123';

    if ($username === $adminUsername && $password === $adminPassword) {
        $_SESSION['is_admin'] = true;
        header('Location: admin_recettes.php');
        exit;
    } else {
        // message d'erreur traduit via la nouvelle section 'auth'
        $erreur = $t['auth']['error'];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<main>
    <h1><?= htmlspecialchars($t['auth']['title']) ?></h1>

    <?php if ($erreur): ?>
        <p style="color: red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="username"><?= htmlspecialchars($t['auth']['username']) ?> :</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password"><?= htmlspecialchars($t['auth']['password']) ?> :</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit"><?= htmlspecialchars($t['auth']['submit']) ?></button>
    </form>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
