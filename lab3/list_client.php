
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="list_guest.css">
</head>
<body>
<div class="input-two">
    <h1>reservation</h1>
    <button class="return"><a href="index.php" class="retur">reteurn</a></button>

    <table id="tables">
        <thead>
            <tr>
                <th>num</th>
                <th>nom complet</th>
                <th>numero de telephone</th>
                <th>num passeport / cin</th>
                <th>Address</th>
                <th>Action</th>
                

            </tr>
        </thead>
        <?php
            $pdo = new PDO('mysql:host=localhost;dbname=hotel','root','');
            $produits = $pdo->query('SELECT * FROM client')->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <tbody id="table-body">

                <?php 
                    foreach($produits as $clients):
                ?>
                
                    <tr>
                        <td style="background-color:  rgba(224, 255, 206, 1);"><?= $clients['id'] ?></td>      
                        <td><?= $clients ? $clients['nom'] . ' ' . $clients['prenom'] : '' ?></td>
                        <td><?= $clients ? $clients['telephone'] : '' ?></td>
                        <td><?= $clients['cin_passeport'] ?></td>
                        <td><?= $clients['adresse'] ?></td>
                        <td>
                            <a href="reservation.php?client_id=<?= $clients['id'] ?>" class="supp">Compléter</a>
                            <a href="supprimer_client.php?id=<?= $clients['id']?>" class="supp">Supprimer</a>
                        <a href="modifier_client.php?id=<?= $clients['id']?>" class="supp">Modifier</a>
                    </td>  
                    
                        
                    </tr>
        <?php endforeach; ?>
        </tbody>
        
    </table>
</div>
</body>
</html>