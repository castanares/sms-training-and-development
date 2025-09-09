<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include 'dbconn.php';

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents("php://input"), $deleteData);
    $id = isset($deleteData['id']) ? intval($deleteData['id']) : 0;

    if (!$id) {
        echo json_encode(['error' => 'Invalid enrollment ID']);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM training_enrollments WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => $stmt->error]);
    }
    exit;
}

// Handle GET request: fetch all enrollments
$sql = "SELECT te.id, u.first_name, u.last_name, tp.name AS program, te.progress,
               CASE WHEN te.progress >= 100 THEN 'Completed' ELSE 'Enrolled' END AS status
        FROM training_enrollments te
        JOIN users u ON te.user_id = u.id
        JOIN training_programs tp ON te.training_id = tp.id
        ORDER BY te.id DESC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => $conn->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $row['employee_name'] = $row['first_name'] . ' ' . $row['last_name'];
    $data[] = $row;
}

echo json_encode($data);
exit;
?>
