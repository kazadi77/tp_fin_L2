<?php
// Connexion à la base de données avec PDO

$hote = 'localhost';
$nom_bd = 'kalasa_kani';
$utilisateur_bd = 'root';
$mot_de_passe_bd = 'zadio26';

try {
    $connexion = new PDO(
        "mysql:host=$hote;dbname=$nom_bd;charset=utf8mb4",
        $utilisateur_bd,
        $mot_de_passe_bd
    );
    // Pour que les erreurs SQL soient visibles pendant le développement
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
