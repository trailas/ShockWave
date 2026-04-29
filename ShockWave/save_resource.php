<?php
// DEBUG (optional, remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once './db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in.");
}

$userId = $_SESSION['user_id'];

// --------------------
// COLLECT FORM INPUTS
// --------------------

// Resource type (from radio buttons: name="resourceType")
$type = $_POST['resourceType'] ?? 'other';

// Required name
$name = trim($_POST['name'] ?? '');
if ($name === '') {
    die("Resource name is required.");
}

// Optional description
$description = trim($_POST['description'] ?? '');

// Disaster ID
$disaster_id = !empty($_POST['disaster_id']) ? (int)$_POST['disaster_id'] : null;

// Coordinates
$lat = isset($_POST['location_lat']) ? floatval($_POST['location_lat']) : null;
$lng = isset($_POST['location_lng']) ? floatval($_POST['location_lng']) : null;

if ($lat === null || $lng === null) {
    die("Location was not set. Click on the map to place the resource.");
}

// Capacity
$capacity = isset($_POST['capacity_estimate']) && $_POST['capacity_estimate'] !== ''
    ? (int)$_POST['capacity_estimate']
    : null;

// Full / not full (radio: 0 or 1)
$isFull = isset($_POST['is_full']) ? (int)$_POST['is_full'] : 0;

// Contact phone
$phone = $_POST['contact_phone'] ?? null;

// Plan fields
$selectedPlanId = !empty($_POST['plan_id']) ? (int)$_POST['plan_id'] : null;
$newPlanName    = trim($_POST['new_plan_name'] ?? '');
$planDescription = trim($_POST['plan_description'] ?? '');

// AI flag (this won't affect SQL structure)
$useAi = !empty($_POST['use_ai']);


// --------------------------------------------
// OPTIONAL: SIMPLE AI AUTO-SUGGESTION HANDLER
// --------------------------------------------
// (Does not use chat UI. Works only if user ticks checkbox.)
if ($useAi) {
    // If user left type as default, we might refine:
    if ($type === 'other' && strlen($description) > 0) {
        // simple heuristic: (replace with API if needed)
        if (stripos($description, 'water') !== false) $type = 'water';
        if (stripos($description, 'food') !== false)  $type = 'food';
        if (stripos($description, 'medical') !== false) $type = 'hospital';
    }

    // Auto-create plan name if none chosen
    if ($selectedPlanId === null && $newPlanName === '' && $disaster_id) {
        $newPlanName = "Auto Plan for Disaster #" . $disaster_id;
    }
}


// --------------------------------------------
// CREATE NEW PLAN IF NEEDED
// --------------------------------------------
$finalPlanId = $selectedPlanId;

if ($newPlanName !== '') {
    // Ensure table exists (safe fallback in case it doesn't)
    $conn->query("SHOW TABLES LIKE 'emergency_plans'");
    if ($conn->affected_rows > 0) {

        $stmtPlan = $conn->prepare("
            INSERT INTO emergency_plans (disaster_id, creator_id, name, description, status)
            VALUES (?, ?, ?, ?, 'active')
        ");
        $stmtPlan->bind_param(
            "iiss",
            $disaster_id,
            $userId,
            $newPlanName,
            $planDescription
        );
        $stmtPlan->execute();
        $finalPlanId = $stmtPlan->insert_id;
        $stmtPlan->close();
    }
}



// --------------------------------------------
// INSERT RESOURCE
// --------------------------------------------

$stmt = $conn->prepare("
INSERT INTO resources 
(disaster_id, creator_id, plan_id, type, name, description, location_lat, location_lng, capacity_estimate, is_full, contact_phone)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "iiisssddiis",
    $disaster_id,   // may be null
    $userId,
    $finalPlanId,   // may be null
    $type,
    $name,
    $description,
    $lat,
    $lng,
    $capacity,
    $isFull,
    $phone
);

$stmt->execute();
$stmt->close();

header("Location: app_resource_management.php?success=1");
exit;
