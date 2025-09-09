<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'dbconn.php';

// --- Read JSON body ---
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$first   = $data['first_name'] ?? '';
$last    = $data['last_name'] ?? '';
$email   = strtolower(trim($data['email'] ?? ''));
$passw   = $data['password'] ?? '';
$confirm = $data['confirm_password'] ?? '';

// --- Basic validation ---
if (!$first || !$last || !$email || !$passw || !$confirm) {
  http_response_code(400);
  echo json_encode(["message" => "All fields are required."]);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(["message" => "Invalid email address."]);
  exit;
}

if ($passw !== $confirm) {
  http_response_code(422);
  echo json_encode(["message" => "Passwords do not match."]);
  exit;
}

// --- Email uniqueness check ---
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
  http_response_code(409);
  echo json_encode(["message" => "Email already in use."]);
  $check->close();
  $conn->close();
  exit;
}
$check->close();

// --- Insert user (all default role = Employee) ---
$hash = password_hash($passw, PASSWORD_BCRYPT);
$role = "Employee";

$ins = $conn->prepare("
  INSERT INTO users (first_name, last_name, email, password, role)
  VALUES (?, ?, ?, ?, ?)
");
$ins->bind_param("sssss", $first, $last, $email, $hash, $role);

if ($ins->execute()) {
  http_response_code(201);
  echo json_encode(["message" => "User registered successfully", "role" => $role]);
} else {
  http_response_code(500);
  echo json_encode(["message" => "Registration failed"]);
}

$ins->close();
$conn->close();
