<?php
header("Content-Type: application/json");
require_once "./db_connect.php";

session_start();

if (!isset($conn)) {
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// POST DATA
$incidentType = $_POST["incidentType"] ?? "";
$description  = $_POST["description"] ?? "";
$assignedUnit = $_POST["assignedUnit"] ?? "";   // MUST BE UNIT ID
$lat          = floatval($_POST["lat"] ?? 0);
$lng          = floatval($_POST["lng"] ?? 0);

$userId = $_SESSION["user_id"] ?? 1;

// MAP INCIDENT → REQUEST TYPE
switch ($incidentType) {
    case "fire":
        $requestType = "fire";
        break;
    case "medical":
        $requestType = "ambulance";
        break;
    default:
        $requestType = "police";
        break;
}

// 1) INSERT EMERGENCY REQUEST
$sql = "
    INSERT INTO emergency_requests
        (user_id, request_type, description, location_lat, location_lng, status, created_at)
    VALUES
        (?, ?, ?, ?, ?, 'pending', NOW())
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issdd", $userId, $requestType, $description, $lat, $lng);
$stmt->execute();
$requestId = $stmt->insert_id;
$stmt->close();

// If NO UNIT was selected → return early
if (!$assignedUnit || !is_numeric($assignedUnit)) {
    echo json_encode(["success" => true, "request_id" => $requestId, "note" => "No unit assigned"]);
    exit;
}

// 2) ASSIGN UNIT TO THIS REQUEST
$sql2 = "
    UPDATE units
    SET 
        emergency_request_id = ?,
        assigned_at = NOW(),
        status = 'assigned'
    WHERE id = ?
";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("ii", $requestId, $assignedUnit);
$stmt2->execute();
$stmt2->close();

// 3) UPDATE emergency_requests.assigned_at (optional)
$conn->query("UPDATE emergency_requests SET assigned_at = NOW() WHERE id = $requestId");

// DONE
echo json_encode([
    "success" => true,
    "message" => "Unit assigned successfully",
    "request_id" => $requestId,
    "unit_id" => $assignedUnit
]);
