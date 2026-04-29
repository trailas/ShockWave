<?php
require_once "db_connect.php";

header('Content-Type: application/json');

// Filter: ONLY Romania + Germany
$sql = "
    SELECT
        id,
        type,
        title,
        description,
        severity_level,
        location_lat,
        location_lng,
        start_time
    FROM disasters
    WHERE 
        -- 🇷🇴 Romania
        (location_lat BETWEEN 43 AND 49
         AND location_lng BETWEEN 20 AND 30)
    OR
        -- 🇩🇪 Germany
        (location_lat BETWEEN 47 AND 55
         AND location_lng BETWEEN 5 AND 16)
";

$res = mysqli_query($conn, $sql);

$features = [];

while ($row = mysqli_fetch_assoc($res)) {
    $features[] = [
        "type" => "Feature",
        "geometry" => [
            "type" => "Point",
            "coordinates" => [
                (float)$row["location_lng"],
                (float)$row["location_lat"]
            ]
        ],
        "properties" => [
            "id" => (int)$row["id"],
            "type" => $row["type"],
            "title" => $row["title"],
            "description" => $row["description"],
            "severity_level" => (int)$row["severity_level"],
            "start_time" => $row["start_time"]
        ]
    ];
}

echo json_encode([
    "type" => "FeatureCollection",
    "features" => $features
]);
?>
