<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hotel Nkba</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_index.css">
</head>
<body>

    <nav>
        <a href="#home">Accueil</a>
        <a href="#guest">Guests</a>
        <a href="#reservation">Reservations</a>
        
    </nav>
    <div class="video">
    <video autoplay loop muted src="bg.mp4"></video>
    </div>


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

            <a href="list_client.php" class="card" style="text-decoration:none; color:inherit;">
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

            <a href="reservation.php" class="card" style="text-decoration:none; color:inherit;">
                <img src="salle-de-reception-d-hotel-de-luxe-et-restaurant-lounge-avec-plafond-haut.jpg" />
                <h3>Nouvelle Réservation</h3>
                <p>Créer une réservation en quelques clics.</p>
            </a>

            <a href="list_reservation.php" class="card" style="text-decoration:none; color:inherit;">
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
