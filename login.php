<?php
include 'db_connect.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['mot_de_passe'];

    $sql = "SELECT * FROM utilisateurs WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $user['mot_de_passe'])) {
            echo json_encode([
                "status" => "success",
                "message" => "Connexion reussie",
                "user" => [
                    "id" => $user['id'],
                    "nom" => $user['nom_complet'],
                    "role" => $user['role']
                ]
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => "Mot de passe incorrect"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Utilisateur non trouve"]);
    }
}
?>
