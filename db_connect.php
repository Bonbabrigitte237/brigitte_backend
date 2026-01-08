<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "brigitte";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Connexion echouee: " . mysqli_connect_error()]));
}
?>
