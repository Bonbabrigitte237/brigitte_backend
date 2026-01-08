<?php
include 'db_connect.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom_enfant = $_POST['nom_enfant'];
    $date_naiss = $_POST['date_naissance'];
    $heure_naiss = $_POST['heure_naissance'];
    $lieu = $_POST['lieu_naissance'];
    $sexe = $_POST['sexe'];
    $nom_pere = $_POST['nom_pere'];
    $nom_mere = $_POST['nom_mere'];

    $sql = "INSERT INTO declarations (nom_enfant, date_naissance, heure_naissance, lieu_naissance, sexe, nom_pere, nom_mere, statut) 
            VALUES ('$nom_enfant', '$date_naiss', '$heure_naiss', '$lieu', '$sexe', '$nom_pere', '$nom_mere', 'En attente')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Declaration enregistree"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Methode non autorisee"]);
}
?>
