<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hotel Nkba</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
    *{ 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
        font-family: 'Poppins', sans-serif;
    }
    body{ 
        background: #f5f5f5; 
    }

    header{ 
        background: url('https://images.unsplash.com/photo-1501117716987-c8e1ecb2103c') center/cover no-repeat; 
        height: 70vh; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        color: white; 
        text-shadow: 0 2px 8px rgba(0,0,0,0.7); 
    }

    header h1{ 
        font-size: 4rem; 
        font-weight: 700; 
    }
    header p{ 
        font-size: 1.2rem; 
        margin-top: 10px; 
    }

    nav{ 
        background: #222; 
        padding: 15px; 
        text-align: center; 
    }
    nav a{ 
        color: #fff; 
        margin: 0 20px; 
        text-decoration: none; 
        font-weight: 500; 
    }
    nav a:hover{ 
        color: #fa4908ff; 
    }

    section{ 
        padding: 60px 10%; 
    }
    h2{
        font-size: 2.3rem; 
        margin-bottom: 20px; 
        color: #333; 
    }
    p{ 
        color: #555; 
    }


    .cards{ 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
        gap: 25px; 
        margin-top: 40px; 
    }

    .card{ 
        background: white; 
        padding: 20px; 
        border-radius: 20px; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
        transition: 0.2s; 
    }
    .card:hover{ 
        transform: translateY(-10px); 
    }
    .card img{ 
        width: 100%; 
        border-radius: 15px; 
    }
    .card h3{ 
        margin: 15px 0; 
    }

    footer{ 
        background: #222; 
        color: #ddd; 
        text-align: center; 
        padding: 25px; 
        margin-top: 50px; 
    }
    </style>
</head>
<body>

    <nav>
        <a href="#home">Accueil</a>
        <a href="#guest">Guests</a>
        <a href="#reservation">Reservations</a>
        
    </nav>

    <header id="home">
        <div>
            <h1>Hotel Nkba</h1>
            <p>Luxury • Comfort • Experience</p>
        </div>
    </header>

    <section id="guest">
        <h2>Gestion des Guests</h2>
        <p>Ajoutez, modifiez et gérez vos invités facilement avec un système moderne et simple d'utilisation.</p>

        <div class="cards">

            <a href="reservation-client.php" class="card" style="text-decoration:none; color:inherit;">
                <img src="maroc.avif" />
                <h3>Ajouter un Guest</h3>
                <p>Enregistrez les informations du client rapidement.</p>
            </a>

            <a href="list_guest.php" class="card" style="text-decoration:none; color:inherit;">
                <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf" />
                <h3>Liste des Guests</h3>
                <p>Consultez et gérez la liste complète de vos invités.</p>
            </a>

        </div>
    </section>
<section id="reservation">
        <h2>Gestion des Réservations</h2>
        <p>Système simple pour gérer les réservations : dates, chambres, paiements, et disponibilité.</p>

        <div class="cards">

            <a href="reservations.php" class="card" style="text-decoration:none; color:inherit;">
                <img src="salle-de-reception-d-hotel-de-luxe-et-restaurant-lounge-avec-plafond-haut.jpg" />
                <h3>Nouvelle Réservation</h3>
                <p>Créer une réservation en quelques clics.</p>
            </a>

            <a href="table.php" class="card" style="text-decoration:none; color:inherit;">
                <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b" />
                <h3>Liste des Réservations</h3>
                <p>Voir toutes les réservations avec les détails complets.</p>
            </a>

        </div>
    </section>

    <footer id="contact">
        <p>© 2025 Hotel Nkba — Tous droits réservés</p>
    </footer>

</body>
</html>
