<?php
require_once "include/config.php";

$valid = "";
$message = "";
$messagee = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom =$_POST['nom'];
    $email = htmlspecialchars(trim($_POST['email']));
    $numero = htmlspecialchars(trim($_POST['numero']));
    $password = $_POST['password'];

    if (!empty($nom) && !empty($numero) && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 8) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO client_register (nom_complet, email, numero ,  mot_de_passe, role) VALUES (?, ?, ?,?,'client')");
        try {
            $stmt->execute([$nom, $email, $numero , $password_hash]);
            $valid = "Inscription reussie. <a href='login.php'>Connexion</a>";
        }catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Email déjà utilisé.";
            } else {
                $message = "Erreur lors de l'inscription.";
            }
        }
    } else {
        $messagee = "Tous les champs sont obligatoires et mot de passe ≥ 6 caractères.";
        
    }
}
    

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S'inscrire - HOTEL NEKBA</title>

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
            margin-top: 3%;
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
            <a href="login.php">Se connecter</a>
        </div>
    </div>

    <div class="container">
        <div class="form-box">
            <h1>Créer un compte</h1>
            <form action="inscrire.php" method="post">
                <div class="input-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom" >
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" >

                    <p style="color:rgba(255, 9, 9, 0.9); "><?php echo $message ;?></p>
                </div>

                <div class="input-group">
                    <label>Numero De Telephone</label>
                    <input type="number" name="numero" >
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" >
                </div>

                <button type="submit" class="btn">S’inscrire</button>
                <br><br>
                <p style="color:rgba(255, 9, 9, 0.9); "><?php echo $messagee ;?></p>
                <p style="color:rgba(0, 255, 17, 0.9); "><?php echo $valid ;?></p>

                <p class="login-link">
                    Déjà un compte ? <a href="login.php">Se connecter</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>
