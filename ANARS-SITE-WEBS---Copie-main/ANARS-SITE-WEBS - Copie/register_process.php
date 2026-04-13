<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $num_pension = $_POST['num_pension'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (prenom, nom, num_pension, telephone, email, password, status) VALUES (?, ?, ?, ?, ?, ?, 'en_attente')");
        $stmt->execute([$prenom, $nom, $num_pension, $telephone, $email, $password]);
        
        echo "<script>alert('Inscription envoyée ! Un administrateur va valider votre compte.'); window.location.href='index.php';</script>";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "<script>alert('Erreur : Cet email ou numéro de pension existe déjà.'); window.history.back();</script>";
        } else {
            echo "Erreur : " . $e->getMessage();
        }
    }
}
?>