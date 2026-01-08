<?php
header("Content-Type: application/json");
$conn = new mysqli("127.0.0.1", "root", "", "brigitte");

$email = $_POST["email"] ?? "";
$code  = $_POST["code"] ?? "";

if (empty($email) || empty($code)) {
    echo json_encode(["status" => "error", "message" => "Données manquantes"]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM utilisateurs WHERE email = ? AND code_confirmation = ?");
$stmt->bind_param("ss", $email, $code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $update = $conn->prepare("UPDATE utilisateurs SET est_actif = 1 WHERE email = ?");
    $update->bind_param("s", $email);
    $update->execute();
    echo json_encode(["status" => "success", "message" => "Compte activé !"]);
} else {
    echo json_encode(["status" => "error", "message" => "Code invalide"]);
}
$conn->close();
?>
