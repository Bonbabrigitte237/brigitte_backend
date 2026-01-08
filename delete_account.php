<?php
header('Content-Type: application/json');

// Connexion à la base de données
$conn = new mysqli("127.0.0.1", "root", "", "brigitte");

// Vérification de la connexion
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Erreur de connexion DB"]));
}

// Récupération de l'email envoyé par l'application Flutter
$email = $_POST['email'] ?? '';

if (empty($email)) {
    echo json_encode(["status" => "error", "message" => "Veuillez saisir votre email pour supprimer le compte"]);
    exit;
}

// Préparation de la requête de suppression
$stmt = $conn->prepare("DELETE FROM utilisateurs WHERE email = ?");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    // On vérifie si une ligne a effectivement été supprimée
    if ($stmt->affected_rows > 0) {
        echo json_encode(["status" => "success", "message" => "Votre compte a été supprimé définitivement."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Aucun compte trouvé avec cet e-mail."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Erreur lors de la suppression."]);
}

$stmt->close();
$conn->close();
?>
