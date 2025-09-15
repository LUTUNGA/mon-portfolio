<?php
// Inclure le fichier de connexion à la base de données
require_once 'includes/db.php';

// Vérifier si la requête est de type POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et nettoyage des données du formulaire
    $nom = trim($_POST['name']);
    $email = trim($_POST['email']);
    $sujet = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Vérification que les champs ne sont pas vides
    if (!empty($nom) && !empty($email) && !empty($sujet) && !empty($message)) {
        try {
            // Préparation de la requête d'insertion
            $sql = "INSERT INTO contact_messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            
            // Exécution de la requête avec les données
            $stmt->execute([$nom, $email, $sujet, $message]);

            // Redirection vers la page d'accueil avec un message de succès
            header('Location: index.php?status=success');
            exit();

        } catch (PDOException $e) {
            // En cas d'erreur de la base de données, rediriger avec un message d'erreur
            header('Location: index.php?status=error');
            exit();
        }
    } else {
        // Si des champs sont vides, rediriger avec un message d'erreur
        header('Location: index.php?status=error');
        exit();
    }
} else {
    // Si l'accès est direct et non via le formulaire, rediriger vers l'accueil
    header('Location: index.php');
    exit();
}
?>