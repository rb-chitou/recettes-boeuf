<?php
// includes/footer.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chargement des traductions
$lang = $_SESSION['lang'] ?? 'fr';
$t = require __DIR__ . "/../translations/$lang.php";
?>
<footer>
    <p>
        &copy; <?= date("Y") ?> – <?= htmlspecialchars($t['footer']['text']) ?>
    </p>

    <nav>
        <ul>
            <li>
                <a href="/pages/contact.php">
                    <?= htmlspecialchars($t['nav']['contact']) ?>
                </a>
            </li>
        </ul>
    </nav>

    <div class="social-media">
        <a href="https://www.facebook.com" target="_blank">Facebook</a>
        <a href="https://www.instagram.com" target="_blank">Instagram</a>
        <a href="https://www.twitter.com" target="_blank">Twitter</a>
    </div>
</footer>
</body>
</html>
