<?php
// Configuration des paramètres de connexion
$host = '127.0.0.1';
$dbname = 'anars_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $msg = $e->getMessage();
    $conseil = "Vérifiez que MySQL est lancé (bouton vert dans XAMPP).";
    
    if (strpos($msg, 'Unknown database') !== false) {
        $conseil = "La base de données '<strong>$dbname</strong>' n'existe pas. Créez-la dans phpMyAdmin et importez votre script SQL.";
    } elseif (strpos($msg, 'Access denied') !== false) {
        $conseil = "Les identifiants (root / vide) ne correspondent pas à votre configuration MySQL.";
    }

    die("<div style='font-family:sans-serif; padding:20px; border:2px solid red; background:#fff5f5;'>
            <h2 style='color:red;'>Erreur de connexion</h2>
            <p><strong>Message :</strong> $msg</p>
            <p style='background:#fff; padding:10px; border-left:4px solid red;'>💡 <strong>Conseil :</strong> $conseil</p>
         </div>");
}
?>