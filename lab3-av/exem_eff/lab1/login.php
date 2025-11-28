<?php
session_start();
require_once "include/config.php";

$message = "";

if (isset($_POST['ok'])) {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (!empty($email) && !empty($pass)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $pdo->prepare("SELECT * FROM client_register WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() == 1) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                

                if (password_verify($pass, $user['mot_de_passe'])) {
                    $_SESSION['user'] = $user;
                    $_SESSION['nom'] = $user['nom_complet']; 
                    $_SESSION['role'] = $user['role'];

                    if ($user['role'] == 'admin') {
                        header('Location: table.php');
                        exit;
                    } elseif ($user['role'] == 'client') {
                        header('Location: indexlogin.php');
                        exit;
                    } else {
                        $message = "Rôle d'utilisateur inconnu.";
                    }
                } else {
                    $message = "Email ou mot de passe incorrect.";
                    echo $message;
                }
            } else {
                $message = "Email ou mot de passe incorrect.";
                echo $message;
            }
        } else {
            $message = "Adresse email invalide.";
            echo $message;
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
        echo $message;
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Se connecter - HOTEL NEKBA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #002244, #004488);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }

        .form-box h1 {
            text-align: center;
            color: #002244;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            color: #333;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #aaa;
            border-radius: 10px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #004488;
            box-shadow: 0 0 5px #004488;
        }

        .btn {
            width: 100%;
            background: #004488;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #0066aa;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
        }

        .login-link a {
            color: #004488;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .navbar {
            position: absolute;
            top: 0;
            width: 100%;
            background: rgba(0, 34, 68, 0.9);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            font-size: 22px;
            letter-spacing: 1px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }

        .navbar a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>HÔTEL NEKBA</h2>
        <div>
            <a href="index.php">Accueil</a>
            <a href="inscrire.php">S’inscrire</a>
        </div>
    </div>

    <div class="container">
        <div class="form-box">
            <h1>Connexion</h1>
            <form action="login.php" method="post">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" >
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" >
                </div>

                <button type="submit" class="btn" name="ok">Se connecter</button>

                <p class="login-link">
                    Pas encore de compte ? <a href="inscrire.php">Créer un compte</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>
