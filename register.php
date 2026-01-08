<?php
include 'db_connect.php';

// Configuration pour l'application Flutter
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération des données du formulaire
    $nom = $_POST['nom_complet'];
    $email = $_POST['email'];
    $role = $_POST['role']; // 'parent' ou 'agent_sante'
    
    // Hachage du mot de passe
    $pass = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role) 
            VALUES ('$nom', '$email', '$pass', '$role')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Inscription reussie"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Methode non autorisee"]);
}
?>
