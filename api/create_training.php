<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, DELETE, PUT");
header("Access-Control-Allow-Headers: Content-Type");

include 'dbconn.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {

    case "GET":
        if(isset($_GET['id'])){
            $id = intval($_GET['id']);
            $res = $conn->query("SELECT * FROM training_programs WHERE id=$id");
            echo json_encode($res->fetch_assoc());
        } else {
            $res = $conn->query("SELECT * FROM training_programs ORDER BY id DESC");
            $rows = [];
            while($row = $res->fetch_assoc()){
                $rows[] = $row;
            }
            echo json_encode($rows);
        }
        break;

    case "POST":
        // Handle both Create and Update
        $id         = $_POST['id'] ?? '';
        $name       = $_POST['name'] ?? '';
        $start_date = $_POST['start_date'] ?? '';
        $end_date   = $_POST['end_date'] ?? '';
        $capacity   = $_POST['capacity'] ?? '';

        if (!$name || !$start_date || !$end_date || !$capacity) {
            echo json_encode(["error" => "Missing required fields"]);
            exit;
        }

        if ($id) {
            // Update
            $stmt = $conn->prepare("UPDATE training_programs SET name=?, start_date=?, end_date=?, capacity=? WHERE id=?");
            $stmt->bind_param("sssii", $name, $start_date, $end_date, $capacity, $id);
            $ok = $stmt->execute();
            echo json_encode($ok ? ["success" => "Training updated successfully!"] : ["error" => "Failed to update training"]);
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO training_programs (name, start_date, end_date, capacity) VALUES (?,?,?,?)");
            $stmt->bind_param("sssi", $name, $start_date, $end_date, $capacity);
            $ok = $stmt->execute();
            echo json_encode($ok ? ["success" => "Training created successfully!"] : ["error" => "Failed to create training"]);
        }
        break;

    case "DELETE":
        parse_str(file_get_contents("php://input"), $_DELETE);
        $id = intval($_DELETE['id'] ?? 0);
        if($id > 0){
            $stmt = $conn->prepare("DELETE FROM training_programs WHERE id=?");
            $stmt->bind_param("i", $id);
            $ok = $stmt->execute();
            echo json_encode($ok ? ["success" => "Training deleted successfully!"] : ["error" => "Failed to delete training"]);
        } else {
            echo json_encode(["error" => "Invalid ID"]);
        }
        break;

    default:
        echo json_encode(["error" => "Invalid request method"]);
}
