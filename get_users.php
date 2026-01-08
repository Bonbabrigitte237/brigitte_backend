<?php
// On force l'affichage des erreurs pour comprendre ce qui cloche
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

$conn = new mysqli("127.0.0.1", "root", "", "brigitte", 3306);
if ($conn->connect_error) {
    die(json_encode(["erreur" => "Connexion echouee"]));
}

$result = $conn->query("SELECT * FROM utilisateurs");
$data = array();

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>
