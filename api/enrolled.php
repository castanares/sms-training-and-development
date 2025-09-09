<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(200);

include 'dbconn.php'; // DB connection

// Helper function for JSON response
function response($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    response(['error' => 'User not logged in'], 401);
}

$user_id = $_SESSION['user_id'];

switch ($_SERVER['REQUEST_METHOD']) {

    case 'GET':
        // Fetch all enrollments for logged-in user
        $stmt = $conn->prepare("
            SELECT tp.id, tp.name, tp.start_date, tp.end_date, te.progress
            FROM training_enrollments te
            JOIN training_programs tp ON te.training_id = tp.id
            WHERE te.user_id=?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $enrollments = [];
        while ($row = $result->fetch_assoc()) {
            if (!isset($row['progress']) || $row['progress'] === null) $row['progress'] = 0; // default 0%
            $enrollments[] = $row;
        }

        response($enrollments);
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input || !isset($input['training_id'])) {
            response(['error' => 'Missing training_id'], 400);
        }

        $training_id = intval($input['training_id']);
        $status = 'enrolled';

        // Check if training exists
        $checkTraining = $conn->prepare("SELECT id FROM training_programs WHERE id=?");
        $checkTraining->bind_param("i", $training_id);
        $checkTraining->execute();
        if ($checkTraining->get_result()->num_rows === 0) {
            response(['error' => 'Training not found'], 404);
        }

        // Check if already enrolled
        $checkEnroll = $conn->prepare("SELECT id FROM training_enrollments WHERE user_id=? AND training_id=?");
        $checkEnroll->bind_param("ii", $user_id, $training_id);
        $checkEnroll->execute();
        if ($checkEnroll->get_result()->num_rows > 0) {
            response(['success' => 'Already enrolled']);
        }

        // Insert enrollment
        $stmt = $conn->prepare("INSERT INTO training_enrollments (user_id, training_id, status, enrolled_at, progress) VALUES (?, ?, ?, NOW(), 0)");
        $stmt->bind_param("iis", $user_id, $training_id, $status);

        if ($stmt->execute()) {
            response(['success' => 'Enrollment registered'], 201);
        } else {
            response(['error' => $stmt->error], 500);
        }
        break;

    default:
        response(['error' => 'Method not allowed'], 405);
}
?>
