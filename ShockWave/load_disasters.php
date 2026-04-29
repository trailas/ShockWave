<?php
// load_disasters.php
// Returns JSON list of disasters filtered by optional radius around a point.

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/db_connect.php';
if (!isset($conn) || !$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database connection not initialized']);
    exit;
}

function getFloat(string $key, ?float $default = null): ?float
{
    if (!isset($_GET[$key]) || $_GET[$key] === '') {
        return $default;
    }
    return floatval($_GET[$key]);
}

function getString(string $key, ?string $default = null): ?string
{
    if (!isset($_GET[$key]) || $_GET[$key] === '') {
        return $default;
    }
    return trim($_GET[$key]);
}

// ---------------------------------------------------------------------
// INPUTS FROM FRONTEND
// ---------------------------------------------------------------------

$country    = getString('country');     // UI only, not used yet in SQL
$region     = getString('region');      // UI only
$city       = getString('city');        // UI only
$centerLat  = getFloat('center_lat');
$centerLng  = getFloat('center_lng');
$radiusKm   = getFloat('radius_km', 0);

// Optional disaster type filter from UI (string like "earthquake", "wildfire", "accident", "weather")
$frontendType = getString('type');
$typeColumnValue = null;
if ($frontendType) {
    // ✅ FINAL MAPPING (what you confirmed):
    // accident        → major_road_accident
    // wildfire        → fire
    // weather         → extreme_weather
    $map = [
        'earthquake'        => 'earthquake',
        'flood'             => 'flood',
        'floods'            => 'flood',
        'wildfire'          => 'fire',
        'fire'              => 'fire',
        'accident'          => 'major_road_accident',
        'explosion'         => 'accident_explosion',
        'public_health'     => 'public_health',
        'road'              => 'major_road_accident',
        'terror'            => 'terror_attack',
        'terror_attack'     => 'terror_attack',
        'weather'           => 'extreme_weather',
        'extreme_weather'   => 'extreme_weather',
        'other'             => 'other',
    ];
    if (isset($map[$frontendType])) {
        $typeColumnValue = $map[$frontendType];
    }
}

// ---------------------------------------------------------------------
// BUILD QUERY
// ---------------------------------------------------------------------

try {
    $params = [];
    $types  = '';

    $hasRadius = $centerLat !== null && $centerLng !== null && $radiusKm > 0;

    if ($hasRadius) {
        // Haversine formula
        $sql = "
            SELECT
                d.id,
                d.type,
                d.title,
                d.description,
                d.severity_level,
                d.location_lat,
                d.location_lng,
                d.start_time,
                d.created_at,
                (
                    6371 * ACOS(
                        COS(RADIANS(?)) *
                        COS(RADIANS(d.location_lat)) *
                        COS(RADIANS(d.location_lng) - RADIANS(?)) +
                        SIN(RADIANS(?)) *
                        SIN(RADIANS(d.location_lat))
                    )
                ) AS distance_km
            FROM disasters d
            WHERE 1
        ";

        $params[] = $centerLat;
        $params[] = $centerLng;
        $params[] = $centerLat;
        $types   .= 'ddd';
    } else {
        // No radius filter
        $sql = "
            SELECT
                d.id,
                d.type,
                d.title,
                d.description,
                d.severity_level,
                d.location_lat,
                d.location_lng,
                d.start_time,
                d.created_at,
                NULL AS distance_km
            FROM disasters d
            WHERE 1
        ";
    }

    // Only active/monitoring disasters (you can change this)
    $sql .= " AND d.status IN ('active','monitoring')";

    // Optional type filter
    if ($typeColumnValue !== null) {
        $sql      .= " AND d.type = ?";
        $params[]  = $typeColumnValue;
        $types    .= 's';
    }

    // Optional time filter: last 365 days
    $sql .= " AND d.start_time >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 365 DAY)";

    if ($hasRadius) {
        $sql .= " HAVING distance_km <= ?";
        $params[] = $radiusKm;
        $types   .= 'd';
    }

    // Order & limit
    $sql .= " ORDER BY d.start_time DESC, d.id DESC LIMIT 500";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        throw new Exception("Failed to execute query: " . $stmt->error);
    }

    $result = $stmt->get_result();
    $disasters = [];

    while ($row = $result->fetch_assoc()) {
        $severityLevel = (int)$row['severity_level'];
        $severityText  = 'low';
        if ($severityLevel >= 3) {
            $severityText = 'high';
        } elseif ($severityLevel === 2) {
            $severityText = 'medium';
        }

        $disasters[] = [
            'id'          => (int)$row['id'],
            'type'        => $row['type'],
            'title'       => $row['title'],
            'description' => $row['description'],
            'severity'    => [
                'level' => $severityLevel,
                'label' => $severityText,
            ],
            'lat'         => (float)$row['location_lat'],
            'lng'         => (float)$row['location_lng'],
            'start_time'  => $row['start_time'],
            'created_at'  => $row['created_at'],
            'distance_km' => $row['distance_km'] !== null ? (float)$row['distance_km'] : null,
        ];
    }

    $stmt->close();
    $conn->close();

    echo json_encode([
        'success'      => true,
        'count'        => count($disasters),
        'country'      => $country,
        'region'       => $region,
        'city'         => $city,
        'center_lat'   => $centerLat,
        'center_lng'   => $centerLng,
        'radius_km'    => $radiusKm,
        'disasters'    => $disasters,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => $e->getMessage(),
    ]);
}
