<?php
require_once __DIR__ . '/../config/functions.php';

// Destroy session and redirect
session_destroy();
header('Location: ' . BASE_URL . '/index.php');
exit();
?>
