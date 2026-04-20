<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $pdo = new PDO('mysql:host=localhost;dbname=hotel','root','');

    $sqlState = $pdo->prepare('DELETE FROM client WHERE id=?');
    $sqlState->execute([$id]);

    header('location: list_client.php');
    exit;
}
?>
