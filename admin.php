<?php
session_start();

if(!isset($_SESSION["pseudo"])){
    header('location: index.php');
}
require_once 'includes/db.php';
// ...

$message_success = '';
$message_error = '';

// --- LOGIQUE POUR AJOUTER UN PROJET ---
// --- LOGIQUE POUR AJOUTER UN PROJET ---
if (isset($_POST['add_projet'])) {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $technologies = trim($_POST['technologies']);
    $lien_projet = trim($_POST['lien_projet']);
    $lien_github = trim($_POST['lien_github']);

    if (!empty($titre) && !empty($description) && !empty($technologies)) {
        $image_url = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image_name = uniqid() . '-' . basename($_FILES['image']['name']);
            $target_dir = "uploads/";
            $target_file = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Vérification simple du type de fichier
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $message_error = "Seuls les fichiers JPG, JPEG, PNG & GIF sont autorisés.";
            } else {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $image_url = $image_name;
                } else {
                    $message_error = "Erreur lors du téléchargement de l'image.";
                }
            }
        }

        if ($message_error === '') {
            try {
                $sql = "INSERT INTO projets (titre, description, technologies, lien_projet, lien_github, image_url) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$titre, $description, $technologies, $lien_projet, $lien_github, $image_url]);
                $message_success = "Le projet a été ajouté avec succès !";
            } catch (PDOException $e) {
                $message_error = "Erreur lors de l'ajout du projet : " . $e->getMessage();
            }
        }
    } else {
        $message_error = "Veuillez remplir tous les champs obligatoires.";
    }
}

// --- LOGIQUE POUR METTRE À JOUR UN PROJET ---
if (isset($_POST['update_projet'])) {
    $id = (int)$_POST['id_projet'];
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $technologies = trim($_POST['technologies']);
    $lien_projet = trim($_POST['lien_projet']);
    $lien_github = trim($_POST['lien_github']);
    $image_url = null;

    if (!empty($titre) && !empty($description) && !empty($technologies)) {
        // Gérer le téléchargement de la nouvelle image
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image_name = uniqid() . '-' . basename($_FILES['image']['name']);
            $target_dir = "uploads/";
            $target_file = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
                $message_error = "Seuls les fichiers JPG, JPEG, PNG & GIF sont autorisés.";
            } else {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // Suppression de l'ancienne image si elle existe
                    $stmt = $pdo->prepare("SELECT image_url FROM projets WHERE id = ?");
                    $stmt->execute([$id]);
                    $old_image = $stmt->fetchColumn();
                    if ($old_image && file_exists($target_dir . $old_image)) {
                        unlink($target_dir . $old_image);
                    }
                    $image_url = $image_name;
                } else {
                    $message_error = "Erreur lors du téléchargement de la nouvelle image.";
                }
            }
        } else {
            // Si pas de nouvelle image, on garde l'ancienne
            $stmt = $pdo->prepare("SELECT image_url FROM projets WHERE id = ?");
            $stmt->execute([$id]);
            $image_url = $stmt->fetchColumn();
        }

        if ($message_error === '') {
            try {
                $sql = "UPDATE projets SET titre = ?, description = ?, technologies = ?, lien_projet = ?, lien_github = ?, image_url = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$titre, $description, $technologies, $lien_projet, $lien_github, $image_url, $id]);
                $message_success = "Le projet a été mis à jour avec succès !";
            } catch (PDOException $e) {
                $message_error = "Erreur lors de la mise à jour du projet : " . $e->getMessage();
            }
        }
    } else {
        $message_error = "Veuillez remplir tous les champs obligatoires.";
    }
}

// --- LOGIQUE POUR SUPPRIMER UN PROJET ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_projet' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        // Récupérer le nom du fichier image pour le supprimer
        $stmt = $pdo->prepare("SELECT image_url FROM projets WHERE id = ?");
        $stmt->execute([$id]);
        $image_to_delete = $stmt->fetchColumn();

        $sql = "DELETE FROM projets WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $message_success = "Le projet a été supprimé avec succès.";

        // Supprimer le fichier physique
        if ($image_to_delete && file_exists('uploads/' . $image_to_delete)) {
            unlink('uploads/' . $image_to_delete);
        }
    } catch (PDOException $e) {
        $message_error = "Erreur lors de la suppression du projet : " . $e->getMessage();
    }
}
// --- LOGIQUE POUR AJOUTER UNE COMPÉTENCE (déjà existant) ---
if (isset($_POST['add_competence'])) {
    $nom_competence = trim($_POST['nom_competence']);
    $type_competence = trim($_POST['type_competence']);

    if (!empty($nom_competence) && !empty($type_competence)) {
        try {
            $sql = "INSERT INTO competences (nom_competence, type_competence) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom_competence, $type_competence]);
            $message_success = "La compétence a été ajoutée avec succès !";
        } catch (PDOException $e) {
            $message_error = "Erreur lors de l'ajout de la compétence : " . $e->getMessage();
        }
    } else {
        $message_error = "Veuillez remplir tous les champs.";
    }
}

// --- LOGIQUE POUR SUPPRIMER UNE COMPÉTENCE ---
if (isset($_GET['action']) && $_GET['action'] == 'delete_competence' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $sql = "DELETE FROM competences WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $message_success = "La compétence a été supprimée avec succès.";
    } catch (PDOException $e) {
        $message_error = "Erreur lors de la suppression de la compétence : " . $e->getMessage();
    }
}

// --- LOGIQUE POUR METTRE À JOUR UNE COMPÉTENCE ---
if (isset($_POST['update_competence'])) {
    $id = (int)$_POST['id_competence'];
    $nom_competence = trim($_POST['nom_competence']);
    $type_competence = trim($_POST['type_competence']);

    if (!empty($nom_competence) && !empty($type_competence)) {
        try {
            $sql = "UPDATE competences SET nom_competence = ?, type_competence = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom_competence, $type_competence, $id]);
            $message_success = "La compétence a été mise à jour avec succès !";
        } catch (PDOException $e) {
            $message_error = "Erreur lors de la mise à jour de la compétence : " . $e->getMessage();
        }
    } else {
        $message_error = "Veuillez remplir tous les champs.";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Administration</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Styles CSS pour la page d'administration */
        body { background-color: #f4f4f4; }
        .admin-container { max-width: 960px; margin: auto; padding: 40px 20px; }
        .admin-menu { display: flex; justify-content: center; margin-bottom: 40px; gap: 20px; }
        .admin-menu a { padding: 10px 20px; text-decoration: none; color: #fff; background: #007BFF; border-radius: 5px; transition: background 0.3s; }
        .admin-menu a:hover { background: #0056b3; }
        h2 { color: #007BFF; text-align: center; margin-bottom: 20px; }
        
        .admin-form {
            display: flex;
            flex-direction: column;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .admin-form label, .admin-form input, .admin-form textarea, .admin-form button { width: 100%; }
        .admin-form label { margin-top: 10px; margin-bottom: 5px; font-weight: bold; }
        .admin-form input, .admin-form textarea { padding: 10px; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 10px; }
        .admin-form button { padding: 10px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .admin-form button:hover { background-color: #0056b3; }
        .message-success { color: green; text-align: center; margin-bottom: 15px; }
        .message-error { color: red; text-align: center; margin-bottom: 15px; }

        .list-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .list-table th, .list-table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .list-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .list-table tr:hover {
            background-color: #f9f9f9;
        }
        .list-table .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #007BFF;
        }
        .list-table .actions a.delete {
            color: red;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-menu">
        <a href="admin.php?section=projets">Gérer les Projets</a>
        <a href="admin.php?section=competences">Gérer les Compétences</a>
        <a href="admin.php?section=messages">Voir les Messages</a>
        <a href="logout.php">Déconnexion</a>
    </div>

    <?php if ($message_success): ?>
        <p class="message-success"><?= $message_success ?></p>
    <?php endif; ?>
    <?php if ($message_error): ?>
        <p class="message-error"><?= $message_error ?></p>
    <?php endif; ?>

    <?php
    $action_message = '';
    $current_project = null;
    $current_competence = null;

    if (isset($_GET['action'])) {
        if ($_GET['action'] == 'edit_projet' && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
            $stmt->execute([$id]);
            $current_project = $stmt->fetch();
            $action_message = '<h3>Modifier le projet</h3>';
        }
        if ($_GET['action'] == 'edit_competence' && isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $stmt = $pdo->prepare("SELECT * FROM competences WHERE id = ?");
            $stmt->execute([$id]);
            $current_competence = $stmt->fetch();
            $action_message = '<h3>Modifier la compétence</h3>';
        }
    }

    if (isset($_GET['section'])) {
        switch ($_GET['section']) {
            case 'projets':
                echo "<h2>Gestion des Projets</h2>";
                echo $action_message;
                ?>
                <form action="admin.php?section=projets" method="POST" class="admin-form" enctype="multipart/form-data">
    <?php if ($current_project): ?>
        <input type="hidden" name="id_projet" value="<?= htmlspecialchars($current_project['id']) ?>">
        <input type="hidden" name="update_projet" value="1">
    <?php else: ?>
        <input type="hidden" name="add_projet" value="1">
    <?php endif; ?>

    <label for="titre">Titre :</label>
    <input type="text" id="titre" name="titre" value="<?= $current_project ? htmlspecialchars($current_project['titre']) : '' ?>" required>

    <label for="description">Description :</label>
    <textarea id="description" name="description" rows="5" required><?= $current_project ? htmlspecialchars($current_project['description']) : '' ?></textarea>

    <label for="technologies">Technologies :</label>
    <input type="text" id="technologies" name="technologies" value="<?= $current_project ? htmlspecialchars($current_project['technologies']) : '' ?>" placeholder="Ex: PHP, MySQL, HTML" required>

    <label for="lien_projet">Lien vers le projet :</label>
    <input type="url" id="lien_projet" name="lien_projet" value="<?= $current_project ? htmlspecialchars($current_project['lien_projet']) : '' ?>">

    <label for="lien_github">Lien vers GitHub :</label>
    <input type="url" id="lien_github" name="lien_github" value="<?= $current_project ? htmlspecialchars($current_project['lien_github']) : '' ?>">
    
    <label for="image">Image du projet :</label>
    <input type="file" id="image" name="image">
    <?php if ($current_project && $current_project['image_url']): ?>
        <p style="margin-top:10px;">Image actuelle : <img src="uploads/<?= htmlspecialchars($current_project['image_url']) ?>" alt="Image du projet" style="max-width: 100px; vertical-align: middle;"></p>
    <?php endif; ?>

    <button type="submit"><?= $current_project ? 'Mettre à jour le projet' : 'Ajouter le projet' ?></button>
</form>

                <hr style="margin: 40px 0;">
                
                <h3>Liste des projets</h3>
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Technologies</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM projets ORDER BY id DESC");
                        $projets = $stmt->fetchAll();
                        if (count($projets) > 0):
                            foreach ($projets as $projet):
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($projet['titre']) ?></td>
                                    <td><?= substr(htmlspecialchars($projet['description']), 0, 100) ?>...</td>
                                    <td><?= htmlspecialchars($projet['technologies']) ?></td>
                                    <td class="actions">
                                        <a href="admin.php?section=projets&action=edit_projet&id=<?= $projet['id'] ?>">Modifier</a>
                                        <a href="admin.php?section=projets&action=delete_projet&id=<?= $projet['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')" class="delete">Supprimer</a>
                                    </td>
                                </tr>
                                <?php
                            endforeach;
                        else:
                            ?>
                            <tr><td colspan="4" style="text-align:center;">Aucun projet pour le moment.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <?php
                break;

            case 'competences':
                echo "<h2>Gestion des Compétences</h2>";
                echo $action_message;
                ?>
                <form action="admin.php?section=competences" method="POST" class="admin-form">
                    <?php if ($current_competence): ?>
                        <input type="hidden" name="id_competence" value="<?= htmlspecialchars($current_competence['id']) ?>">
                        <input type="hidden" name="update_competence" value="1">
                    <?php else: ?>
                        <input type="hidden" name="add_competence" value="1">
                        <h3>Ajouter une nouvelle compétence</h3>
                    <?php endif; ?>
                    <label for="nom_competence">Nom de la compétence :</label>
                    <input type="text" id="nom_competence" name="nom_competence" value="<?= $current_competence ? htmlspecialchars($current_competence['nom_competence']) : '' ?>" required>
                    <label for="type_competence">Catégorie :</label>
                    <input type="text" id="type_competence" name="type_competence" value="<?= $current_competence ? htmlspecialchars($current_competence['type_competence']) : '' ?>" placeholder="Ex: Langages & Frameworks" required>
                    <button type="submit"><?= $current_competence ? 'Mettre à jour la compétence' : 'Ajouter la compétence' ?></button>
                </form>

                <hr style="margin: 40px 0;">

                <h3>Liste des compétences</h3>
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>Compétence</th>
                            <th>Catégorie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM competences ORDER BY id DESC");
                        $competences = $stmt->fetchAll();
                        if (count($competences) > 0):
                            foreach ($competences as $competence):
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($competence['nom_competence']) ?></td>
                                    <td><?= htmlspecialchars($competence['type_competence']) ?></td>
                                    <td class="actions">
                                        <a href="admin.php?section=competences&action=edit_competence&id=<?= $competence['id'] ?>">Modifier</a>
                                        <a href="admin.php?section=competences&action=delete_competence&id=<?= $competence['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette compétence ?')" class="delete">Supprimer</a>
                                    </td>
                                </tr>
                                <?php
                            endforeach;
                        else:
                            ?>
                            <tr><td colspan="3" style="text-align:center;">Aucune compétence pour le moment.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <?php
                break;

            case 'messages':
                echo "<h2>Messages de Contact</h2>";
                echo "<table class='list-table'>";
                echo "<thead><tr><th>Nom</th><th>Email</th><th>Sujet</th><th>Message</th><th>Date</th></tr></thead>";
                echo "<tbody>";

                try {
                    $stmt = $pdo->query("SELECT nom, email, sujet, message, date_envoi FROM contact_messages ORDER BY date_envoi DESC");
                    $messages = $stmt->fetchAll();

                    if (count($messages) > 0) {
                        foreach ($messages as $msg) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($msg['nom']) . "</td>";
                            echo "<td>" . htmlspecialchars($msg['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($msg['sujet']) . "</td>";
                            echo "<td>" . nl2br(htmlspecialchars($msg['message'])) . "</td>";
                            echo "<td>" . $msg['date_envoi'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center;'>Aucun message pour le moment.</td></tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='5' style='text-align:center; color:red;'>Erreur de chargement des messages : " . $e->getMessage() . "</td></tr>";
                }

                echo "</tbody>";
                echo "</table>";
                break;
            default:
                echo "<p style='text-align:center;'>Sélectionnez une section dans le menu ci-dessus.</p>";
        }
    } else {
        echo "<p style='text-align:center;'>Bienvenue dans votre tableau de bord. Utilisez le menu pour gérer le contenu de votre portfolio.</p>";
    }
    ?>
</div>

</body>
</html>