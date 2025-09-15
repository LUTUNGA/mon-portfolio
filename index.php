<?php require_once 'includes/db.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio - Emma Lutunga</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        echo '<div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; text-align: center;">Votre message a été envoyé avec succès !</div>';
    } elseif ($_GET['status'] == 'error') {
        echo '<div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; text-align: center;">Une erreur est survenue, veuillez réessayer.</div>';
    }
}
?>

    <header>
        <nav>
            <h1>E.L</h1>
            <ul>
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#a_propos">À propos</a></li>
                <li><a href="#projets">Projets</a></li>
                <li><a href="#competences">Compétences</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="accueil">
            <img src="./image/profil.jpg" class="profile-pic" alt="Photo de profil" style="border-radius: 50%; margin-bottom: 20px; width: 15rem; height: 15rem;">
            <h2>Bonjour, je suis <span>Emmanuel LUTUNGA</span>, développeur web et Analyste des données</h2>
            <p>Spécialisé en informatique de gestion, je transforme les défis complexes en solutions logicielles efficaces.</p>
            <a href="./CV LOTONGA YEMBA Emmanuel.pdf" download="CV LOTONGA YEMBA Emmanuel.pdf" class="btn">Télécharger mon CV</a>
        </section>

        <section id="a_propos">
            <h2>À propos de moi</h2>
            <p>
                Licencié en informatique de gestion, je suis passionné par l'intersection entre la technologie et les besoins des entreprises. Mon parcours m'a permis de développer une double compétence : la maîtrise technique du développement et une compréhension approfondie des enjeux de gestion.
            </p>
            <p>
                J'excelle dans la conception et le développement d'applications robustes, en utilisant des langages comme PHP et en gérant des bases de données MySQL. Je suis constamment à l'affût des nouvelles technologies pour créer des solutions performantes et innovantes.
            </p>
            <div class="downloads-btn">
                 <a href="./CV LOTONGA YEMBA Emmanuel.pdf" download="Mon-CV-Emmanuel LOTONGA.pdf" class="btn">Télécharger mon CV</a>
                 <a href="lettre de motivation.pdf" download="Ma-Lettre-Motivation.pdf" class="btn">Télécharger ma lettre de motivation</a>
            </div>
        </section>

        <section id="projets">
            <h2>Mes projets</h2>
            <div class="project-grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM projets ORDER BY id DESC");
    $projets = $stmt->fetchAll();

    foreach ($projets as $projet) {
        echo '<div class="project-item">';
        if ($projet['image_url']) {
            echo '<img src="uploads/' . htmlspecialchars($projet['image_url']) . '" alt="Image du projet" style="width:100%; height:auto; border-radius: 8px; margin-bottom: 15px;">';
        }
        echo '<h3>' . htmlspecialchars($projet['titre']) . '</h3>';
        echo '<p>' . htmlspecialchars($projet['description']) . '</p>';
        echo '<p><strong>Technologies :</strong> ' . htmlspecialchars($projet['technologies']) . '</p>';
        if ($projet['lien_projet']) {
            echo '<a href="' . htmlspecialchars($projet['lien_projet']) . '" class="btn-sm">Voir le projet</a>';
        }
        if ($projet['lien_github']) {
            echo '<a href="' . htmlspecialchars($projet['lien_github']) . '" class="btn-sm">Code source</a>';
        }
        echo '</div>';
    }
    ?>
</div>
        </section>

        <section id="competences">
            <h2>Mes compétences</h2>
            <div class="skills-grid">
    <?php
    // Récupération des compétences, groupées par leur catégorie
    $stmt = $pdo->query("SELECT DISTINCT type_competence FROM competences");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($categories as $categorie) {
        echo '<div class="skills-category">';
        echo '<h3>' . htmlspecialchars($categorie) . '</h3>';
        echo '<ul>';
        
        // Récupération des compétences pour la catégorie actuelle
        $stmt_skills = $pdo->prepare("SELECT nom_competence FROM competences WHERE type_competence = ?");
        $stmt_skills->execute([$categorie]);
        $skills = $stmt_skills->fetchAll();
        
        foreach ($skills as $skill) {
            echo '<li>' . htmlspecialchars($skill['nom_competence']) . '</li>';
        }

        echo '</ul>';
        echo '</div>';
    }
    ?>
</div>
        </section>

        <section id="contact">
    <h2>Me contacter</h2>
    <p>N'hésitez pas à me contacter pour toute opportunité professionnelle ou question. Je suis disponible pour discuter de vos projets.</p>
    
    <form action="contact.php" method="POST" class="contact-form">
        <label for="name">Nom complet :</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Adresse e-mail :</label>
        <input type="email" id="email" name="email" required>

        <label for="subject">Sujet :</label>
        <input type="text" id="subject" name="subject" required>

        <label for="message">Votre message :</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit" class="btn">Envoyer le message</button>
    </form>
</section>
    </main>

    <footer>
        <p>&copy; 2025 Emmanuel Lutunga. Tous droits réservés.</p>
        <div class="social-links">
            <a href="https://linkedin.com/in/votrenom" target="_blank">LinkedIn</a>
            <a href="https://github.com/votrenom" target="_blank">GitHub</a>
             <a href="./admin-login.php">admin</a>
        </div>
    </footer>
<style>
    @keyframes pulse {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
    100% {
        transform: scale(1);
    }
}

.profile-pic {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #007BFF;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.4);
    animation: pulse 2s infinite ease-in-out; /* Applique l'animation de pulsation */
}
</style>
</body>
</html>