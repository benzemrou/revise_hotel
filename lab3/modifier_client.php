<?php
    $pdo = new PDO('mysql:host=localhost;dbname=hotel','root','');

    $id = $_GET['id'];
    $sqlState = $pdo->prepare('SELECT * FROM client WHERE id=?');
    $sqlState->execute([$id]);
    $client = $sqlState->fetch(PDO::FETCH_ASSOC);
?>
<?php

$pdo = new PDO('mysql:host=localhost;dbname=hotel','root','');

    if(isset($_POST['ajouter'])){
        $id = $_POST['id'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $telephone = $_POST['telephone'];
        $cin = $_POST['cin'];
        $adresse = $_POST['adresse'];


        if(!empty($nom)&& !empty($prenom)&& !empty($telephone)&& !empty($cin)&& !empty($adresse)){
            $sqlState = $pdo->prepare('UPDATE client SET nom=?,prenom=?,telephone=?,cin_passeport=?,adresse=? WHERE id=?');
            $sqlState->execute([$nom,$prenom,$telephone,$cin,$adresse,$id]);
            header("location: list_client.php");

        }
        else{
            echo 'error';

        }
    }
    $produits = $pdo->query('SELECT * FROM client')->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style_client.css">
</head>
<body>
    <form action="" method="post" id="form">   
    <div class="container-one">
        <div class="content-one">
            <h1>Reservation</h1>
                <div class="tout">
                    <div class="input-one">
                        <input type="text" id="visiteur" placeholder="nom" name="id" value="<?= $client['id']?>" readonly>
                        <input type="text" id="visiteur" placeholder="nom" name="nom" value="<?= $client['nom']?>">
                        <input type="text" id="passeport" placeholder="prenome" name="prenom" value="<?= $client? $client['nom'] . ' ' . $client['prenom'] : '' ?>">
                        <input type="tele" id="telephone" placeholder="telephone" name="telephone" value="<?= $client['telephone']?>">
                        <input type="text" id="telephone" placeholder="Num passeport / CIN" name="cin" value="<?= $client['cin_passeport']?>">
                        <input type="text" id="telephone" placeholder="adresse" name="adresse" value="<?= $client['adresse']?>">

                       
                        <div class="buton-one">
                            <button name="ajouter">Ajouter</button>
                        </div>
                    </div>
                </div>
        </div>
        
    </div>
    </form>
    <script src="reserjs.js"> 
    </script>
</body>
</html>