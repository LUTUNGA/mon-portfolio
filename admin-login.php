<?php
session_start();
require_once 'includes/db.php';

if(isset($_POST["connexion"])){
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $ver = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $ver->execute([$email]);
    $user=$ver->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['pseudo'] = $user['pseudo'];
        header("location: admin.php");
        exit();
    }else{
        $alert = "Adresse email ou mont de passe incorrect !";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .login-container {
            width: 400px;
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        .login-container h2 {
            margin-bottom: 20px;
            color: #007BFF;
        }
        .login-container input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .login-container button {
            width: 100%;
            padding: 10px;
            background: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .login-container button:hover {
            background: #0056b3;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Accès à l'administration</h2>
        <p style="color: red;"><?php if(isset($alert)) echo $alert; ?></p>
        <form action="admin-login.php" method="POST">
            <input type="text" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit" name="connexion">Se connecter</button>
        </form>
    </div>
</body>
</html>