<?php
// A inclure en haut de chaque page qui nécessite d'être connecté
session_start();

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: /kalasa-kani/auth/login.php');
    exit;
}
