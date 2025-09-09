<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PUT");
header("Access-Control-Allow-Headers: Content-Type");

include 'dbconn.php';

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Join training_enrollments with users and training_programs to get names
$sql = "SELECT te.id, u.first_name, u.last_name, tp.name AS program, te.progress,
               CASE WHEN te.progress >= 100 THEN 'Completed' ELSE 'In Progress' END AS status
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
