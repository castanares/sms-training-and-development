<?php
session_start(); // ✅ Start session

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'dbconn.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$email = strtolower(trim($data['email'] ?? ''));
$passw = $data['password'] ?? '';

if (!$email || !$passw) {
  http_response_code(400);
  echo json_encode(["message" => "Email and password are required."]);
  exit;
}

$stmt = $conn->prepare("SELECT id, password, first_name, last_name, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  if (password_verify($passw, $row['password'])) {
    // ✅ Store user session
    $_SESSION['user_id']    = $row['id'];
    $_SESSION['first_name'] = $row['first_name'];
    $_SESSION['last_name']  = $row['last_name'];
    $_SESSION['role']       = $row['role'];
    $_SESSION['email']      = $email;

    http_response_code(200);
    echo json_encode([
      "message" => "Login successful",
      "user" => [
        "id"         => $row['id'],
        "first_name" => $row['first_name'],
        "last_name"  => $row['last_name'],
        "role"       => $row['role']
      ]
    ]);
  } else {
    http_response_code(401);
    echo json_encode(["message" => "Invalid password."]);
  }
} else {
  http_response_code(404);
  echo json_encode(["message" => "User not found."]);
}

$stmt->close();
$conn->close();
