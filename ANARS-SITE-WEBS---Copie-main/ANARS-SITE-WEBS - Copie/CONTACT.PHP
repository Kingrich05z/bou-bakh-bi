<?php
// 1. Démarrage de la session pour les messages d'erreur/succès
session_start();

// 2. Vérification que le formulaire a été envoyé via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Nettoyage des entrées (Protection XSS)
    // On retire les balises HTML et les espaces inutiles
    $nom = htmlspecialchars(strip_tags(trim($_POST['nom'])));
    $prenom = htmlspecialchars(strip_tags(trim($_POST['prenom'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $sujet = htmlspecialchars(strip_tags(trim($_POST['sujet'])));
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // 4. Validation des données
    $erreurs = [];

    if (empty($nom) || empty($prenom) || empty($message)) {
        $erreurs[] = "Tous les champs obligatoires ne sont pas remplis.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Le format de l'adresse email n'est pas valide.";
    }

    // 5. Si aucune erreur, on traite l'envoi
    if (empty($erreurs)) {
        $destinataire = "contact@anars.sn"; // L'email de l'association
        $objet_mail = "Nouveau message ANARS : " . $sujet;
        
        $corps_mail = "Nom : $nom $prenom\n";
        $corps_mail .= "Email : $email\n\n";
        $corps_mail .= "Message :\n$message";

        $headers = "From: webmaster@anars.sn" . "\r\n" .
                   "Reply-To: $email" . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        // Envoi effectif
        if (mail($destinataire, $objet_mail, $corps_mail, $headers)) {
            $_SESSION['success'] = "Votre message a été envoyé avec succès.";
        } else {
            $_SESSION['error'] = "Une erreur technique est survenue lors de l'envoi.";
        }
    } else {
        $_SESSION['error'] = implode("<br>", $erreurs);
    }

    // Redirection vers la page de contact pour afficher le résultat
    header("Location: contact.html");
    exit();
}
?>