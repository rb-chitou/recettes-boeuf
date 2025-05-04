<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/classes/Database.php';

$messageConfirmation = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom     = trim($_POST['nom']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    if ($nom && $email && $message) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO messages (nom, email, message)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$nom, $email, $message]);
        $messageConfirmation = sprintf(
            $t['contact']['thank_you'],
            htmlspecialchars($nom)
        );
    } else {
        $messageConfirmation = $t['contact']['error'];
    }
}
?>

<main>
    <h1><?= htmlspecialchars($t['contact']['title']) ?></h1>

    <?php if ($messageConfirmation): ?>
        <p style="font-weight: bold;">
            <?= htmlspecialchars($messageConfirmation) ?>
        </p>
    <?php endif; ?>

    <form id="formContact" method="POST" onsubmit="return validerFormulaire();">
        <label for="nom"><?= htmlspecialchars($t['contact']['name']) ?> :</label><br>
        <input type="text" id="nom" name="nom" required><br><br>

        <label for="email"><?= htmlspecialchars($t['contact']['email']) ?> :</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="message"><?= htmlspecialchars($t['contact']['message']) ?> :</label><br>
        <textarea id="message" name="message" rows="5" required></textarea><br><br>

        <button type="submit"><?= htmlspecialchars($t['contact']['send']) ?></button>
    </form>
</main>

<script>
// Validation JavaScript
function validerFormulaire() {
    const f = document.getElementById('formContact');
    if (!f.nom.value.trim() ||
        !f.email.value.trim() ||
        !f.message.value.trim()
    ) {
        alert("<?= addslashes($t['contact']['error']) ?>");
        return false;
    }
    return true;
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
