<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

include 'dbconn.php';

$userId = $_SESSION['user_id'] ?? null;
if (!$userId) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // ✅ Fetch profile
    $stmt = $conn->prepare("SELECT first_name, last_name, email, position, department, phone, avatar 
                            FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "first_name" => $row['first_name'],
            "last_name"  => $row['last_name'],
            "email"      => $row['email'],
            "position"   => $row['position'] ?? "Not set",
            "department" => $row['department'] ?? "Not set",
            "phone"      => $row['phone'] ?? "N/A",
            "avatar"     => $row['avatar'] ?: "../../images/user.png"
        ]);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Profile not found"]);
    }

    $stmt->close();

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ✅ Update profile
    $first_name = $_POST['first_name'] ?? '';
    $last_name  = $_POST['last_name'] ?? '';
    $email      = $_POST['email'] ?? '';
    $position   = $_POST['position'] ?? null;
    $department = $_POST['department'] ?? null;
    $phone      = $_POST['phone'] ?? null;
    $avatarPath = null;

    // Basic validation
    if (!$first_name || !$last_name || !$email) {
        http_response_code(400);
        echo json_encode(["message" => "First name, last name, and email are required."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode(["message" => "Invalid email format."]);
        exit;
    }

    // Handle avatar upload
    if (!empty($_FILES['avatar']['name'])) {
        $uploadDir = __DIR__ . "/../uploads/avatars/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['avatar']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile)) {
            $avatarPath = "../../uploads/avatars/" . $fileName; // ✅ relative path for frontend
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Failed to upload avatar."]);
            exit;
        }
    }

    // Build query
    if ($avatarPath) {
        $sql = "UPDATE users 
                SET first_name=?, last_name=?, email=?, position=?, department=?, phone=?, avatar=? 
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $first_name, $last_name, $email, $position, $department, $phone, $avatarPath, $userId);
    } else {
        $sql = "UPDATE users 
                SET first_name=?, last_name=?, email=?, position=?, department=?, phone=? 
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $position, $department, $phone, $userId);
    }

    if ($stmt->execute()) {
        echo json_encode(["message" => "Profile updated successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update profile."]);
    }

    $stmt->close();

} else {
    // ❌ Method not allowed
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
}

$conn->close();
