<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Début du test... ";

$conn = new mysqli("127.0.0.1", "root", "", "brigitte");

if ($conn->connect_error) {
    echo "DÉFAILLANCE : " . $conn->connect_error;
} else {
    echo "SUCCÈS : Connexion à la base de données établie !";
}
?>
