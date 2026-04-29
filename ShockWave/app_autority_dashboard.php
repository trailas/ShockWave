<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "db_connect.php";

/* =======================
   RECEIVED CALLS (LINE)
   ======================= */

mysqli_set_charset($conn, "utf8mb4");

$hours = [];
for ($i = 5; $i >= 0; $i--) {
    $hours[] = date('H:00', strtotime("-$i hour"));
}

$callsData = [
    'police'    => array_fill(0, 6, 0),
    'fire'      => array_fill(0, 6, 0),
    'ambulance' => array_fill(0, 6, 0)
];

$sql = "
    SELECT DATE_FORMAT(created_at,'%H:00') AS h, request_type, COUNT(*) AS c
    FROM emergency_requests
    WHERE created_at >= NOW() - INTERVAL 6 HOUR
    GROUP BY h, request_type
";
$res = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($res)) {
    $idx = array_search($row['h'], $hours);
    $type = $row['request_type'];
    if ($idx !== false && isset($callsData[$type])) {
        $callsData[$type][$idx] = (int)$row['c'];
    }
}

/* =======================
   RADAR DATA
   ======================= */

$totalUnits       = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM units"))['c'];
$availableUnits   = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM units WHERE status='available'"))['c'];
$availability     = $totalUnits ? round(($availableUnits / $totalUnits) * 100) : 0;

$totalResources   = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM resources"))['c'];
$verified         = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM resources WHERE is_verified=1"))['c'];
$supplies         = $totalResources ? round(($verified / $totalResources) * 100) : 0;

$victTotal        = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(victims_count),0) AS c FROM emergency_requests"))['c'];
$victClosed       = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(victims_count),0) AS c FROM emergency_requests WHERE status='closed'"))['c'];
$savedPeople      = $victTotal ? round(($victClosed / $victTotal) * 100) : 0;

$fastReq = (int)mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS c
    FROM units u
    JOIN emergency_requests er ON er.id = u.emergency_request_id
    WHERE u.arrival_at IS NOT NULL
      AND TIMESTAMPDIFF(MINUTE, er.created_at, u.arrival_at) <= 15
"))['c'];

$arrived = (int)mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS c
    FROM units
    WHERE arrival_at IS NOT NULL
"))['c'];

$timeEfficiency = $arrived ? round(($fastReq / $arrived) * 100) : 0;

$radarData = [$availability, $supplies, $savedPeople, $timeEfficiency];

/* ==========================================
   AVERAGE RESPONSE TIME (assignment time)
   ========================================== */

$responsePerType = ['police'=>0,'fire'=>0,'ambulance'=>0];
$responseCount   = ['police'=>0,'fire'=>0,'ambulance'=>0];

$rq = mysqli_query($conn, "
    SELECT er.request_type,
           TIMESTAMPDIFF(
               SECOND,
               er.created_at,
               u.assigned_at
           ) AS sec
    FROM emergency_requests er
    JOIN units u ON u.emergency_request_id = er.id
    WHERE u.assigned_at IS NOT NULL
");


while ($row = mysqli_fetch_assoc($rq)) {
    $type = $row['request_type'];
    $sec  = (int)$row['sec'];
    if (isset($responsePerType[$type])) {
        $responsePerType[$type] += $sec;
        $responseCount[$type]++;
    }
}

foreach ($responsePerType as $type => $total) {
    $count = max(1, $responseCount[$type]);
    $responsePerType[$type] = $total ? round($total / $count, 1) : 0;
}

$maxResponseSec = max($responsePerType);

/* ==========================================
   FAILED RESPONSES
   ========================================== */

$failedPerType = ['police'=>0,'fire'=>0,'ambulance'=>0];

$fr = mysqli_query($conn, "
    SELECT request_type, COUNT(*) AS c
    FROM emergency_requests
    WHERE status='cancelled'
    GROUP BY request_type
");
while ($row = mysqli_fetch_assoc($fr)) {
    if (isset($failedPerType[$row['request_type']])) {
        $failedPerType[$row['request_type']] = (int)$row['c'];
    }
}

/* ==========================================
   ARRIVAL TIME (arrival_at)
   ========================================== */

$arrivalPerType = ['police'=>0,'fire'=>0,'ambulance'=>0];
$arrivalCount   = ['police'=>0,'fire'=>0,'ambulance'=>0];

$aq = mysqli_query($conn, "
    SELECT er.request_type,
           TIMESTAMPDIFF(
               SECOND,
               er.created_at,
               u.arrival_at
           ) AS sec
    FROM emergency_requests er
    JOIN units u ON u.emergency_request_id = er.id
    WHERE u.arrival_at IS NOT NULL
");


while ($row = mysqli_fetch_assoc($aq)) {
    $type = $row['request_type'];
    $sec  = (int)$row['sec'];
    if (isset($arrivalPerType[$type])) {
        $arrivalPerType[$type] += $sec;
        $arrivalCount[$type]++;
    }
}

foreach ($arrivalPerType as $type => $total) {
    $count = max(1, $arrivalCount[$type]);
    $arrivalPerType[$type] = $total ? round($total / $count, 1) : 0;
}

$maxArrivalSec = max($arrivalPerType);

/* ==========================================
   VEHICLES IN USE
   ========================================== */

$vehiclesPerType = ['police'=>0,'fire'=>0,'ambulance'=>0];

$vuRes = mysqli_query($conn, "
    SELECT unit_type, COUNT(*) AS c
    FROM units
    WHERE status IN ('assigned','on_route')
    GROUP BY unit_type
");
while ($row = mysqli_fetch_assoc($vuRes)) {
    $type = $row['unit_type'];
    $count = (int)$row['c'];
    if ($type === 'police') $vehiclesPerType['police'] += $count;
    if ($type === 'fire' || $type === 'fire_truck') $vehiclesPerType['fire'] += $count;
    if ($type === 'ambulance' || $type === 'medical') $vehiclesPerType['ambulance'] += $count;
}

/* ==========================================
   CURRENTLY IN TERRAIN
   ========================================== */

$terrainUnits = [];
$tu = mysqli_query($conn, "
    SELECT unit_type, name, TIMESTAMPDIFF(MINUTE, last_update_at, NOW()) AS m
    FROM units
    WHERE status IN ('assigned','on_route')
    ORDER BY last_update_at DESC
    LIMIT 50
");
while ($row = mysqli_fetch_assoc($tu)) {
    $terrainUnits[] = $row;
}

/* ==========================================
   LATEST CALLS (FIXED)
   ========================================== */

$latestCalls = [];
$lc = mysqli_query($conn, "
    SELECT er.id,
           er.request_type,
           er.description,
           er.created_at,
           COALESCE(us.name,'Unknown') AS user_name,
           un.name AS unit_name,
           un.unit_type
    FROM emergency_requests er
    LEFT JOIN users us ON us.id = er.user_id
    LEFT JOIN units un ON un.emergency_request_id = er.id
    ORDER BY er.created_at DESC
    LIMIT 6
");
while ($row = mysqli_fetch_assoc($lc)) {
    $latestCalls[] = $row;
}

/* Helper */
function formatSeconds($sec): string {
    $sec = max(0, (float)$sec);

    // Convert to int to avoid float ¡ú int precision warnings
    $secInt = (int) round($sec);

    $minutes = intdiv($secInt, 60);
    $seconds = $secInt % 60;

    if ($minutes > 0) {
        return $minutes . "m " . $seconds . "s";
    }
    return $seconds . "s";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Authority Dashboard</title>

    <!-- Vuexy core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background: #f5f6fa !important; }
        .dashboard-container { width: 100%; padding: 20px 32px; }

        .card { border-radius: 14px !important; padding: 18px !important; }

        .chart-small  { max-height: 180px !important; }
        .chart-medium { max-height: 280px !important; }

        .avatar-sm { width: 38px; height: 38px; }

        /* ====== Shared bar styles (response + arrival) ====== */
        .response-metrics { margin-top: 4px; }
        .response-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            gap: 8px;
        }
        .response-row-label {
            width: 50px;
            font-size: 11px;
            color: #6b7280;
        }
        .response-row-time {
            width: 60px;
            font-size: 11px;
            color: #111827;
        }
        .response-bar-wrapper {
            flex: 1;
            height: 6px;
            border-radius: 999px;
            background: #e5e7eb;
            position: relative;
            overflow: hidden;
        }
        .response-bar {
            height: 100%;
            border-radius: 999px;
            position: absolute;
            left: 0;
            top: 0;
        }
        .response-bar.police {
            background: linear-gradient(90deg, #8b5cf6, #6366f1);
        }
        .response-bar.fire {
            background: linear-gradient(90deg, #f97373, #ef4444);
        }
        .response-bar.ambulance {
            background: linear-gradient(90deg, #22c55e, #0ea5e9);
        }
        .response-critical-marker {
            position: absolute;
            right: 20%;
            top: 0;
            bottom: 0;
            width: 1px;
            background: #9ca3af;
            opacity: 0.7;
        }
        .response-critical-label {
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .failed-footer,
        .vehicles-footer {
            margin-top: 14px;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        .failed-label,
        .vehicles-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            color: #6b7280;
        }
        .failed-row {
            display: flex;
            gap: 14px;
            margin-top: 6px;
        }
        .failed-item {
            flex: 1;
            text-align: center;
        }
        .failed-number {
            font-size: 18px;
            font-weight: 600;
            display: block;
        }
        .failed-number.police { color: #6366f1; }
        .failed-number.fire   { color: #ef4444; }
        .failed-number.ambulance{ color: #14b8a6; }
        .mini-label {
            font-size: 11px;
            color: #9ca3af;
        }
        
        .scroll-box {
    max-height: 240px;       /* adjust as needed */
    overflow-y: auto;
    padding-right: 6px;
}

/* Optional: Make scrollbar look nice */
.scroll-box::-webkit-scrollbar {
    width: 6px;
}
.scroll-box::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 5px;
}
.scroll-box::-webkit-scrollbar-track {
    background: transparent;
}

    </style>
</head>
<body>

<?php include "menu.php"; ?>

<div class="layout-page">
    <div class="content-wrapper">
        <div class="dashboard-container">

            <h4 class="fw-bold mb-4">Authority Dashboard</h4>

            <div class="row g-4">
                <!-- COLUMN 1 -->
                <div class="col-xl-4 col-lg-6">
                    <!-- Received Calls -->
                    <div class="card shadow-sm mb-4">
                        <h5>Received Calls</h5>
                        <p class="text-muted small">Last 6 Hours</p>
                        <div style="height: 180px;">
                            <canvas id="lineChart" class="chart-small"></canvas>
                        </div>
                    </div>

                    <!-- Efficiency Overview -->
                    <div class="card shadow-sm mb-4">
                        <h5>Efficiency Overview</h5>
                        <p class="text-muted small">
                            Availability &bull; Supplies &bull; Saved People &bull; Time
                        </p>
                        <div style="height: 260px;">
                            <canvas id="radarChart" class="chart-medium"></canvas>
                        </div>
                    </div>
                </div>

                <!-- COLUMN 2 -->
                <div class="col-xl-3 col-lg-6">

                    <!-- Average Response Time -->
                    <div class="card shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Average Response Time</h5>
                            <span class="response-critical-label">Critical</span>
                        </div>
                        <p class="text-muted small mb-2">Unit assignment time</p>

                        <div class="response-metrics">
                            <?php
                            $typesOrder = [
                                ['key' => 'police',    'label' => 'Police'],
                                ['key' => 'fire',      'label' => 'Fire'],
                                ['key' => 'ambulance', 'label' => 'Medical'],
                            ];
                            foreach ($typesOrder as $t):
                                $key   = $t['key'];
                                $label = $t['label'];
                                $sec   = $responsePerType[$key] ?? 0;
                                $widthPercent = $maxResponseSec > 0 ? ($sec / $maxResponseSec) * 100 : 0;
                                $widthPercent = round($widthPercent, 2);
                                $widthPercent = max(6, $widthPercent);
                            ?>
                            <div class="response-row">
                                <div class="response-row-label"><?= htmlspecialchars($label) ?></div>
                                <div class="response-row-time"><?= formatSeconds($sec) ?></div>
                                <div class="response-bar-wrapper">
                                    <div class="response-bar <?= $key ?>" style="width: <?= $widthPercent ?>%;"></div>
                                    <div class="response-critical-marker"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="failed-footer">
                            <div class="failed-label">FAILED RESPONSES</div>
                            <div class="failed-row">
                                <div class="failed-item">
                                    <span class="failed-number police"><?= $failedPerType['police'] ?></span>
                                    <span class="mini-label">Police</span>
                                </div>
                                <div class="failed-item">
                                    <span class="failed-number fire"><?= $failedPerType['fire'] ?></span>
                                    <span class="mini-label">Fire</span>
                                </div>
                                <div class="failed-item">
                                    <span class="failed-number ambulance"><?= $failedPerType['ambulance'] ?></span>
                                    <span class="mini-label">Medical</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Average Arrival Time -->
                    <div class="card shadow-sm mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Average Arrival Time</h5>
                            <span class="response-critical-label">Critical</span>
                        </div>
                        <p class="text-muted small mb-2">Arrival to scene</p>

                        <div class="response-metrics">
                            <?php foreach ($typesOrder as $t):
                                $key   = $t['key'];
                                $label = $t['label'];
                                $sec   = $arrivalPerType[$key] ?? 0;
                                $widthPercent = $maxArrivalSec > 0 ? ($sec / $maxArrivalSec) * 100 : 0;
                                $widthPercent = round($widthPercent, 2);
                                $widthPercent = max(6, $widthPercent);
                            ?>
                            <div class="response-row">
                                <div class="response-row-label"><?= htmlspecialchars($label) ?></div>
                                <div class="response-row-time"><?= formatSeconds($sec) ?></div>
                                <div class="response-bar-wrapper">
                                    <div class="response-bar <?= $key ?>" style="width: <?= $widthPercent ?>%;"></div>
                                    <div class="response-critical-marker"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="vehicles-footer">
                            <div class="vehicles-label">VEHICLES IN USE</div>
                            <div class="failed-row">
                                <div class="failed-item">
                                    <span class="failed-number police"><?= $vehiclesPerType['police'] ?></span>
                                    <span class="mini-label">Police</span>
                                </div>
                                <div class="failed-item">
                                    <span class="failed-number fire"><?= $vehiclesPerType['fire'] ?></span>
                                    <span class="mini-label">Fire</span>
                                </div>
                                <div class="failed-item">
                                    <span class="failed-number ambulance"><?= $vehiclesPerType['ambulance'] ?></span>
                                    <span class="mini-label">Medical</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- COLUMN 3 -->
                <div class="col-xl-3 col-lg-6">
                    <div class="card shadow-sm mb-4" style="min-height:300px;">
                        <h5>Currently in Terrain</h5>
                    
                        <?php if (empty($terrainUnits)): ?>
                            <p class="text-muted small mb-0 mt-2">No active units right now.</p>
                        <?php else: ?>
                            <div class="scroll-box mt-2">
                            <?php foreach ($terrainUnits as $u): ?>
                                <div class="d-flex align-items-center py-2 border-bottom">
                                    <div>
                                        <strong style="font-size:13px;"><?= htmlspecialchars($u['name']) ?></strong><br>
                                        <small class="text-muted" style="font-size:11px;"><?= (int)$u['m'] ?> min ago</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- COLUMN 4 -->
                <div class="col-xl-2 col-lg-6">
                    <div class="card shadow-sm mb-4" style="min-height:300px;">
                        <h5>Latest Calls</h5>
                    
                        <?php if (empty($latestCalls)): ?>
                            <p class="text-muted small mb-0 mt-2">No recent calls.</p>
                        <?php else: ?>
                            <div class="scroll-box mt-2">
                            <?php foreach ($latestCalls as $c): ?>
                                <div class="d-flex align-items-center py-2 border-bottom">
                                    <div style="max-width:160px;">
                                        <strong style="font-size:13px;"><?= htmlspecialchars($c['user_name']) ?></strong><br>
                                        <small class="text-muted" style="font-size:11px;">
                                            <?= $c['request_type'] ?> <?= htmlspecialchars($c['description']) ?>
                                        </small><br>
                                        <small class="text-muted" style="font-size:10px;"><?= $c['created_at'] ?></small><br>
                                        <small class="text-muted" style="font-size:10px;">
                                            Unit: <?= htmlspecialchars($c['unit_name'] ?: 'No unit assigned yet') ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

            </div><!-- /.row -->

        </div><!-- /.dashboard-container -->
    </div>
</div>

<script>
// PHP -> JS
const lineLabels  = <?= json_encode($hours) ?>;
const callsData   = <?= json_encode($callsData) ?>;
const radarValues = <?= json_encode($radarData) ?>;

// ===== RECEIVED CALLS AREA CHART =====
function createReceivedCallsChart(canvasId, labels, dataSets) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) {
        console.error("Canvas not found:", canvasId);
        return;
    }
    const ctx = canvas.getContext("2d");

    const gradientPolice = ctx.createLinearGradient(0, 0, 0, 300);
    gradientPolice.addColorStop(0, "rgba(76, 137, 245, 0.45)");
    gradientPolice.addColorStop(1, "rgba(76, 137, 245, 0.05)");

    const gradientFire = ctx.createLinearGradient(0, 0, 0, 300);
    gradientFire.addColorStop(0, "rgba(224, 93, 93, 0.45)");
    gradientFire.addColorStop(1, "rgba(224, 93, 93, 0.05)");

    const gradientAmbulance = ctx.createLinearGradient(0, 0, 0, 300);
    gradientAmbulance.addColorStop(0, "rgba(86, 197, 150, 0.45)");
    gradientAmbulance.addColorStop(1, "rgba(86, 197, 150, 0.05)");

    new Chart(ctx, {
        type: "line",
        data: {
            labels: labels,
            datasets: [
                {
                    label: "Police",
                    data: dataSets.police,
                    borderColor: "rgba(76, 137, 245, 1)",
                    backgroundColor: gradientPolice,
                    tension: 0.45,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 0
                },
                {
                    label: "Fire",
                    data: dataSets.fire,
                    borderColor: "rgba(224, 93, 93, 1)",
                    backgroundColor: gradientFire,
                    tension: 0.45,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 0
                },
                {
                    label: "Medical",
                    data: dataSets.ambulance,
                    borderColor: "rgba(86, 197, 150, 1)",
                    backgroundColor: gradientAmbulance,
                    tension: 0.45,
                    fill: true,
                    borderWidth: 3,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: "index" },
            plugins: {
                legend: {
                    labels: {
                        font: { size: 12, weight: "600" },
                        color: "#444",
                        usePointStyle: true,
                        pointStyle: "circle"
                    }
                },
                tooltip: {
                    backgroundColor: "rgba(255,255,255,0.9)",
                    titleColor: "#222",
                    bodyColor: "#333",
                    borderColor: "#ddd",
                    borderWidth: 1,
                    padding: 10,
                    displayColors: true
                }
            },
            scales: {
                x: {
                    ticks: { color: "#777", font: { size: 11 } },
                    grid:  { color: "rgba(200,200,200,0.25)" }
                },
                y: {
                    ticks: { color: "#777", font: { size: 11 } },
                    grid:  { color: "rgba(200,200,200,0.25)" },
                    beginAtZero: true
                }
            }
        }
    });
}

// ===== RADAR CHART =====
new Chart(document.getElementById("radarChart"), {
    type: "radar",
    data: {
        labels: ["Availability", "Supplies", "Saved People", "Time"],
        datasets: [{
            label: "Efficiency (%)",
            data: radarValues,
            backgroundColor: "rgba(76,141,245,0.15)",
            borderColor: "#4c8df5",
            pointBackgroundColor: "#4c8df5"
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            r: {
                angleLines: { color: "#e5e7eb" },
                grid:      { color: "#e5e7eb" },
                ticks:     { display: false },
                suggestedMin: 0,
                suggestedMax: 100,
                pointLabels: { color: "#6b7280", font: { size: 11 } }
            }
        }
    }
});

// init line chart
createReceivedCallsChart("lineChart", lineLabels, callsData);
</script>

</body>
</html>
