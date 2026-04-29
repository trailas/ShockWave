<?php
require_once './db_connect.php';

// Validate and sanitize
$type          = $_POST['type'] ?? null;
$title         = $_POST['title'] ?? null;
$description   = $_POST['description'] ?? null;
$severity      = $_POST['severity'] ?? null;
$lat           = $_POST['lat'] ?? null;
$lng           = $_POST['lng'] ?? null;
$external_id   = $_POST['external_id'] ?? null;
$raw_payload   = $_POST['raw_payload'] ?? null;
$start_time    = $_POST['start_time'] ?? date("Y-m-d H:i:s");

// Must have minimum fields
if (!$type || !$lat || !$lng) {
    http_response_code(400);
    echo json_encode(["error" => "Missing required fields"]);
    exit;
}

// Prevent duplicate events (by external_id)
if ($external_id) {
    $stmt = $conn->prepare("SELECT id FROM disasters WHERE external_id = ?");
    $stmt->bind_param("s", $external_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["status" => "duplicate"]);
        exit;
    }
}

$stmt = $conn->prepare("
    INSERT INTO disasters
    (type, title, description, severity_level, location_lat, location_lng, source, external_id, raw_payload, start_time)
    VALUES (?, ?, ?, ?, ?, ?, 'api', ?, ?, ?)
");

$stmt->bind_param(
    "sssiddsss",
    $type,
    $title,
    $description,
    $severity,
    $lat,
    $lng,
    $external_id,
    $raw_payload,
    $start_time
);

$stmt->execute();

echo json_encode(["status" => "saved", "id" => $stmt->insert_id]);
