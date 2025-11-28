<?php
$pdo = new PDO('mysql:host=localhost;dbname=hotel','root','');

    if(isset($_POST['ajouter'])){
        $visiteur = $_POST['visiteur'];
        $passeport = $_POST['passeport'];
        $telephone = $_POST['telephone'];
        $chanmbre = $_POST['chanmbre'];
        $type = $_POST['type'];
        $arrivee = $_POST['arrivee'];
        $depart = $_POST['depart'];
        $prixnuit = $_POST['prixnuit'];
        $prixtotal = $_POST['prixtotal'];

        if(!empty($visiteur)&& !empty($passeport)&& !empty($telephone)&& !empty($chanmbre)&& !empty($type)&& 
        !empty($arrivee)&& !empty($depart)&& !empty($prixnuit)&& !empty($prixtotal)){
            $sqlState = $pdo->prepare('INSERT INTO `reservation` VALUES(null,?,?,?,?,?,?,?,?,?)');
            $sqlState->execute([$visiteur,$passeport,$telephone,$chanmbre,$type,
            $arrivee,$depart,$prixnuit,$prixtotal]);
            header("location: table.php");

        }
        else{
            echo 'ffffffffffff';

        }
    }
    $produits = $pdo->query('SELECT * FROM reservation')->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <style>
        *{
            box-sizing:border-box;
        }
        h1{
            text-align: center;
        }
        .input-one{
            border-color: aqua;

            /* background-color: red; */
            
            width: 40%;
        
        }
        .tout{
            display: flex;
            background-color: yellow;
            justify-content: center;
        }
        .input-one input{
            display: flex;
            margin-top: 20px;
            width: 100%;
            text-align: center;
            
            height: 20px;
            

        }
        .buton-one{
            display: flex;
            margin-left: 20%;
            gap:15%;
            margin-top: 2%;
            
        }
        .buton-one button{
            width: 30%;
            height: 40px;
            color: rgb(29, 29, 29);
            box-shadow: 1px 2px 3px black, 0 0 25px rgb(255, 255, 255), 0 0 5px rgb(242, 255, 0);
            background-color: aqua;

        }
        .buton-one button:hover{
            background-color: rgb(17, 255, 0);
        }

        #depart{
            
            padding-left:40%;
        }

    </style>
</head>
<body>
    <form action="" method="post">   
    <div class="container-one">
        <div class="content-one">
            <h1>Reservation</h1>
                <div class="tout">
                    <div class="input-one">
                        <input type="text" id="visiteur" placeholder="visiteur" name="visiteur" require>
                        <input type="text" id="passeport" placeholder="passeport" name="passeport">
                        <input type="text" id="telephone" placeholder="telephone" name="telephone">
                        <input type="text" id="chanmbre" placeholder="chanmbre" name="chanmbre">
                        <input type="text" id="type" placeholder="type" name="type">
                        <input type="date" id="depart" placeholder="arrivee" name="arrivee">
                        <input type="date" id="depart" placeholder="depart" name="depart">
                        <input type="text" id="prixnuit" placeholder="prix de nuit" name="prixnuit">
                        <input type="text" id="prixtotal" placeholder="prix total" name="prixtotal">
                        <div class="buton-one">
                            <button name="ajouter">Ajouter</button>
                            <button name="annuler">Annuler</button>
                        </div>
                    </div>
                </div>
        </div>
        
    </div>
    </form>
    <script src="reserjs.js"></script>
</body>
</html>