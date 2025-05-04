<?php
session_start();
if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
header("Location: " . $_SERVER['HTTP_REFERER']); // Redirection vers la page précédente
exit();
?>
