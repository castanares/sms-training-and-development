<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'dbconn.php';

// Only admin should be allowed
if ($_SESSION['role'] !== 'Admin') {
    http_response_code(403);
    echo json_encode(["message" => "Forbidden"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
 case "GET": // Fetch all users
    $result = $conn->query("SELECT id, first_name, last_name, email, role FROM users");
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    echo json_encode($users);
    break;


    case "POST": // Add user
        $data = json_decode(file_get_contents("php://input"), true);
        $first = $data['first_name'] ?? '';
        $last = $data['last_name'] ?? '';
        $email = $data['email'] ?? '';
        $role = $data['role'] ?? 'Employee';
        $password = password_hash($data['password'] ?? '123456', PASSWORD_BCRYPT);

        if (!$first || !$last || !$email) {
            http_response_code(400);
            echo json_encode(["message" => "Missing required fields"]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $first, $last, $email, $password, $role);
        if ($stmt->execute()) {
            echo json_encode(["message" => "User created successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Error creating user"]);
        }
        break;

    case "PUT": // Update user
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? null;
        $first = $data['first_name'] ?? '';
        $last = $data['last_name'] ?? '';
        $email = $data['email'] ?? '';
        $role = $data['role'] ?? '';

        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "User ID required"]);
            exit;
        }

        $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=?, role=? WHERE id=?");
        $stmt->bind_param("ssssi", $first, $last, $email, $role, $id);
        if ($stmt->execute()) {
            echo json_encode(["message" => "User updated successfully"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Error updating user"]);
        }
        break;

case "DELETE": // Delete user
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["message" => "User ID required"]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["message" => "User deleted successfully"]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Error deleting user"]);
    }
    break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
}
$conn->close();
