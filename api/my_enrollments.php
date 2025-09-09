<?php
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error'=>'User not logged in']);
    exit;
}

include 'dbconn.php';

function response($data, $code = 200){
    http_response_code($code);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method){
    case 'GET':
        $user_id = $_SESSION['user_id']; // Only fetch logged-in user's enrollments
        $stmt = $conn->prepare("
            SELECT te.training_id
            FROM training_enrollments te
            WHERE te.user_id=?
        ");
        $stmt->bind_param("i",$user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];
        while($row = $result->fetch_assoc()) $data[] = $row;
        response($data);
        break;

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        if(!$input || !isset($input['training_id'])) response(['error'=>'Missing training_id'],400);

        $user_id = $_SESSION['user_id'];
        $training_id = intval($input['training_id']);
        $status = 'enrolled';

        // Check training exists
        $checkTraining = $conn->prepare("SELECT id FROM training_programs WHERE id=?");
        $checkTraining->bind_param("i",$training_id);
        $checkTraining->execute();
        if($checkTraining->get_result()->num_rows === 0) response(['error'=>'Training not found'],404);

        // Check if already enrolled
        $checkEnroll = $conn->prepare("SELECT id FROM training_enrollments WHERE user_id=? AND training_id=?");
        $checkEnroll->bind_param("ii",$user_id,$training_id);
        $checkEnroll->execute();
        if($checkEnroll->get_result()->num_rows > 0) response(['success'=>'Already enrolled']);

        $stmt = $conn->prepare("INSERT INTO training_enrollments (user_id, training_id, status, enrolled_at) VALUES (?,?,?,NOW())");
        $stmt->bind_param("iis",$user_id,$training_id,$status);
        if($stmt->execute()) response(['success'=>'Enrollment registered'],201);
        else response(['error'=>$stmt->error],500);

        break;

    default:
        response(['error'=>'Method not allowed'],405);
}
