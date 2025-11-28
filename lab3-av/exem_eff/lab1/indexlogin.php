<?php
session_start();

if (!isset($_SESSION['nom'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL NEKBA</title>
    <link rel="stylesheet" href="stylelogin.css">

</head>
<body
style="background-color:rgba(0, 34, 68, 0.9); ">
    <div class="container" >
        <div class="nav_bar">
            <h1 class="titre" id="titre">HÔTEL NEKBA</h1>
            <div class="login lang-menu">
                <img id="flag" class="flag" src="fr.jpg" alt="flag"> 
                <select id="lang">
                    <option value="fr">Fr</option>
                    <option value="en">Eng</option>
                    <option value="jp">Japan</option>
                </select>
                <a href="index.php" id="inscrire">Déconnexion</a>

            </div>
        </div>

        <div class="rservation">
            <h1 class="text" id="text">Trouvez l'hôtel de vos rêves dès aujourd'hui</h1>
            <div class="reser-one">
                <p >
                    <button class="recherch" onclick="recherch()" id="par">ville</button>
                    <button class="recherch" onclick="recherch()" id="par">date</button>
                    <button class="recherch" onclick="recherch()" id="par">ville</button>
                    <div class="reche" id="reche">
                        <ul>
                            <li><a href="#"> <img id="flag" class="flag" src="fr.jpg" alt="flag">  Tetouan</a></li>
                            <li><a href="#"> <img id="flag" class="flag" src="eng.jpg" alt="flag">  Tanger</a></li>
                            <li><a href="#"><img id="flag" class="flag" src="jp.png" alt="flag">  Fes</a></li>
                            <li><a href="#"> <img id="flag" class="flag" src="fr.jpg" alt="flag">  Tetouan</a></li>
                        </ul>
                    </div>
                </p>
            </div>
            <img src="belle-piscine-exterieure-de-luxe-dans-un-hotel-et-complexe.jpg" alt="">
        </div>
        <div class="cart">
            <h1 style="text-align: center; color: aliceblue; font-size: 55px; margin-top: 40px; font-family: inherit;" >
                Hello <?php echo htmlspecialchars($_SESSION['nom']); ?>
            </h1>
            <div class="cart-reservation">
                <img src="chambre-hotel.jpg" alt="" >
                 <div class="cart-text">
                    <h3>chambre vip</h3>
                    <h6>1200 Dh</h6>
                    <button><a href="reservations.php">add</a></button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const translations = {
            fr: {
                titre:"HÔTEL NEKBA",
                text: "Trouvez l'hôtel de vos rêves dès aujourd'hui",
                inscrire: "S'inscrire",
                connecter: "Se connecter",
                par:"ville",
                flag: "fr.jpg"
            },
            en: {
                titre:"HOTEL NEKBA",
                text: "Find your dream hotel today",
                inscrire: "Sign up",
                connecter: "Login",
                par:"city",
                flag: "eng.jpg"
            },
            jp: {
                titre:"ホテル ネクバ",
                text: "今日、あなたの夢のホテルを見つけましょう",
                inscrire: "サインアップ",
                connecter: "ログイン",
                par:"市",
                flag: "jp.png"
            }
        };

        const titre = document.getElementById("titre");
        const langSelect = document.getElementById("lang");
        const text = document.getElementById("text");
        const inscrire = document.getElementById("inscrire");
        const connecter = document.getElementById("connecter");
        const par = document.getElementById("par");
        const flag = document.getElementById("flag");

        langSelect.addEventListener("change", () => {
            const lang = langSelect.value;
            titre.textContent = translations[lang].titre;
            text.textContent = translations[lang].text;
            inscrire.textContent = translations[lang].inscrire;
            connecter.textContent = translations[lang].connecter;
            par.textContent = translations[lang].par;
            flag.src = translations[lang].flag;
            document.documentElement.lang = lang;
            document.body.dir = "ltr"; 
        });
        function recherch(){
            const reche = document.getElementById('reche');
            if(reche.style.display === 'none' || reche.style.display === ''){
                reche.style.display = 'block';
            }
            else{
                reche.style.display = 'none';
            }   
        }
    </script>
</body>
</html>
