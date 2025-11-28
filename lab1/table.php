
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <style>
        h1{
            text-align: center;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
            text-align: center;
            font-size: 25px;
            
        }
        table{
            margin-top: 5%;
            margin-left:8%;
        }
        thead{
            background-color:;
        }
        .supp{
            color:red;
        }
        .return{
            background-color: rgba(254, 255, 222, 1);
            color:black;
            border-color: red;
            width: 10%;
            height: 40px;
            margin:0%;
            padding:0%;
            border-radius: 10px ;
        }
        .return:hover{
            background-color: rgba(109, 255, 61, 1);
            border-color: black;
            color: white;
        }
        .retur{
            text-decoration:none;

        }
        
    </style>
</head>
<body>
<div class="input-two">
    <h1>reservation</h1>
    <button class="return"><a href="reservations.php" class="retur">reteurn</a></button>
    <table id="tables">
        <thead>
            <tr>
                <th>num</th>
                <th>visiteur</th>
                <th>passeport</th>
                <th>telephone</th>
                <th>chanmbre</th>
                <th>type</th>
                <th>arrivee</th>
                <th>depart</th>
                <th>prix de nuit</th>
                <th>prix total</th>
                <th>Action</th>

            </tr>
        </thead>
        <tbody id="table-body">
                <?php
                $pdo = new PDO('mysql:host=localhost;dbname=hotel','root','');
                $produits = $pdo->query('SELECT * FROM reservation')->fetchAll(PDO::FETCH_ASSOC);
                foreach($produits as $produit){
                    ?>
                    <tr>
                        <td><?= $produit['num'] ?></td>
                        <td><?= $produit['visiteur'] ?></td>
                        <td><?= $produit['passeport'] ?></td>
                        <td><?= $produit['tele'] ?></td>
                        <td><?= $produit['chambre'] ?></td>
                        <td><?= $produit['type'] ?></td>
                        <td><?= $produit['arrivee'] ?></td>
                        <td><?= $produit['depart'] ?></td>
                        <td><?= $produit['prixnuit'] ?></td>
                        <td><?= $produit['total'] ?></td>
                        <td><a href="supprimer.php?id=<?= $produit['num']?>" class="supp">Supprimer</a>
                        <a href="modifier.php?id=<?= $produit['num']?>" class="supp">Modifier</a></td>
                        

                        
                    </tr>
                    <?php
                }
            ?>
        </tbody>
        
    </table>
</div>
</body>
</html>