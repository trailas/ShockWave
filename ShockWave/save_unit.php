<?php
header("Content-Type: application/json");
require_once "./db_connect.php";

if (!isset($conn)) {
    echo json_encode(["error" => "DB not connected"]);
    exit;
}

$type = $_POST["type"] ?? "";
$lat  = floatval($_POST["lat"] ?? 0);
$lng  = floatval($_POST["lng"] ?? 0);

if (!$type) {
    echo json_encode(["error" => "Missing unit type"]);
    exit;
}

$sql = "
    INSERT INTO units (
        unit_type,
        current_lat,
        current_lng,
        status,
        emergency_request_id,
        assigned_at,
        departed_at,
        arrival_at,
        is_active,
        last_update_at
    ) VALUES (?, ?, ?, 'available', NULL, NULL, NULL, NULL, 1, NOW())
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sdd", $type, $lat, $lng);

if (!$stmt->execute()) {
    echo json_encode(["error" => "Insert failed", "details" => $stmt->error]);
    exit;
}

echo json_encode([
    "success" => true,
    "unit_id" => $stmt->insert_id
]);

$stmt->close();
