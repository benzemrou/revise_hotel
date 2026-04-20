<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Choix de Réservation</title>
    <link rel="stylesheet" href="style_client.css"> 
    <style>
        .choice-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 100px;
        }

        .card {
            border: 2px solid #ccc;
            border-radius: 10px;
            text-align: center;
            width: 300px;
            transition: 0.3s;
            background-color: #f9f9f9; 
            overflow: hidden; 
        }

        .card:hover {
            border-color: #2ecc71;
            transform: translateY(-5px); 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card a {
            display: block; 
            padding: 60px 20px; 
            text-decoration: none; 
            color: black; 
            font-weight: bold; 
            font-size: 1.2rem;
            height: 100%;
        }

        .card h2 {
            margin: 0;
        }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Reservation?</h1>
    
    <div class="choice-container">
        <div class="card">
            <a href="list_client.php">
                <h2>En ligne / Client déjà inscrit</h2>
            </a>
        </div>

        <div class="card">
            <a href="reservation.php">
                <h2>Nouveau Client</h2>
            </a>
        </div>
    </div>
</body>
</html>