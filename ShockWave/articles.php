<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
session_start();
require_once "./db_connect.php";

// ---------------------------------------------
// 1. LOAD DISASTERS NEAR CLUJ
// ---------------------------------------------
$clujLat = 46.77;
$clujLng = 23.59;
$margin  = 0.4; // ~40km

$clujDisasters = [];
$sql = "SELECT id, type, title
        FROM disasters
        WHERE ABS(location_lat - $clujLat) < $margin
          AND ABS(location_lng - $clujLng) < $margin
        ORDER BY id DESC";
$res = $conn->query($sql);
while ($row = $res->fetch_assoc()) {
    $clujDisasters[] = $row;
}

// ---------------------------------------------
// 2. FORM SUBMISSION → CREATE NEW ARTICLE
// ---------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["create_article"])) {

    $stmt = $conn->prepare("
        INSERT INTO disaster_posts 
        (disaster_id, user_id, title, content, country, region, city, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $user_id = $_SESSION["user_id"] ?? 1;

    $stmt->bind_param(
        "iisssss",
        $_POST["disaster_id"],
        $user_id,
        $_POST["title"],
        $_POST["content"],
        $_POST["country"],
        $_POST["region"],
        $_POST["city"]
    );

    $stmt->execute();
}

// ---------------------------------------------
// 3. LOAD FILTERED ARTICLES
// ---------------------------------------------
$where = [];
$params = [];
$types = "";

if (!empty($_GET["country"])) {
    $where[] = "country LIKE ?";
    $params[] = "%".$_GET["country"]."%";
    $types .= "s";
}
if (!empty($_GET["region"])) {
    $where[] = "region LIKE ?";
    $params[] = "%".$_GET["region"]."%";
    $types .= "s";
}
if (!empty($_GET["city"])) {
    $where[] = "city LIKE ?";
    $params[] = "%".$_GET["city"]."%";
    $types .= "s";
}

$sql = "SELECT * FROM disaster_posts";
if (!empty($where)) {
    $sql .= " WHERE ".implode(" AND ", $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$articles_result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en" class="layout-navbar-fixed layout-menu-fixed layout-compact">

<head>
  <meta charset="utf-8" />
  <title>Emergency Articles | ShockWave</title>

  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
</head>

<body>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    <?php include "./menu.php"; ?>

    <div class="layout-page">

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

          <!-- PAGE HEADER -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
              <h4 class="fw-bold">Emergency Articles</h4>
              <p class="text-muted">Browse community reports linked to disasters.</p>
            </div>

            <button class="btn btn-primary" onclick="toggleCreateForm()">
              Create Article
            </button>
          </div>

          <!-- INLINE CREATE FORM -->
          <div id="createArticleBox" class="card p-4 mb-4" style="display:none;">
            <h4 class="fw-bold mb-3">Create Article</h4>

            <form method="POST">

              <input type="hidden" name="create_article" value="1">

              <div class="mb-3">
                <label class="form-label">Linked Disaster</label>
                <select name="disaster_id" class="form-select" required>
                  <?php foreach ($clujDisasters as $d): ?>
                    <option value="<?= $d['id'] ?>">
                      <?= strtoupper($d['type']) ?> - <?= $d['title'] ?>
                    </option>
                  <?php endforeach; ?>

                  <?php if (empty($clujDisasters)): ?>
                    <option>No disasters near Cluj-Napoca</option>
                  <?php endif; ?>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Article Title</label>
                <input type="text" class="form-control" name="title" required>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label">Country</label>
                  <input type="text" class="form-control" name="country">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">Region</label>
                  <input type="text" class="form-control" name="region">
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label">City</label>
                  <input type="text" class="form-control" name="city">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea class="form-control" name="content" rows="6"></textarea>
              </div>

              <div class="text-end">
                <button type="button" onclick="toggleCreateForm()" class="btn btn-light">Cancel</button>
                <button class="btn btn-primary">Publish Article</button>
              </div>

            </form>
          </div>

          <!-- FILTERS -->
          <form class="card p-3 mb-4" method="GET">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label">Country</label>
                <input name="country" class="form-control">
              </div>
              <div class="col-md-3">
                <label class="form-label">Region</label>
                <input name="region" class="form-control">
              </div>
              <div class="col-md-3">
                <label class="form-label">City</label>
                <input name="city" class="form-control">
              </div>
            </div>

            <div class="text-end mt-3">
              <button class="btn btn-secondary">Apply Filters</button>
            </div>
          </form>

          <!-- ARTICLE LIST -->
          <div class="row">
            <?php while ($a = $articles_result->fetch_assoc()): ?>

              <div class="col-md-4 mb-4">
                <div class="card h-100">
                  <div class="card-body">

                    <span class="badge bg-primary mb-2">
                      <?= htmlspecialchars($a["country"] ?: "Unknown") ?>
                    </span>

                    <h5><?= htmlspecialchars($a["title"]) ?></h5>

                    <p class="text-muted small">
                      <?= htmlspecialchars($a["region"].", ".$a["city"]) ?>
                    </p>

                    <p><?= substr(strip_tags($a["content"]), 0, 120) ?>...</p>

                  </div>
                </div>
              </div>

            <?php endwhile; ?>
          </div>

        </div>
      </div>

    </div>

  </div>
</div>

<script>
function toggleCreateForm() {
    let box = document.getElementById("createArticleBox");
    box.style.display = (box.style.display === "none" ? "block" : "none");

    if (box.style.display === "block") {
        window.scrollTo({ top: 0, behavior: "smooth" });
    }
}
</script>

</body>
</html>
