<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once './db_connect.php';

if (!isset($_SESSION['user_id'])) {
    // You can redirect to login instead
    $_SESSION['user_id'] = 1; // fallback for demo
}
$currentUserId = $_SESSION['user_id'];

// Load disasters
$disasters = [];
if (isset($conn) && $conn) {
    $dq = $conn->query("
    SELECT id, title, type, severity_level, location_lat, location_lng
    FROM disasters
    WHERE location_lat BETWEEN 46.72 AND 46.82
      AND location_lng BETWEEN 23.50 AND 23.70
    ORDER BY created_at DESC
");

    if ($dq) {
        $disasters = $dq->fetch_all(MYSQLI_ASSOC);
    }
}

// Load emergency plans (if table exists)
$plans = [];
if (isset($conn) && $conn) {
    $pq = @$conn->query("SELECT id, name, status FROM emergency_plans ORDER BY created_at DESC");
    if ($pq) {
        $plans = $pq->fetch_all(MYSQLI_ASSOC);
    }
}

// Load resources (join with plans if possible)
$resources = [];
if (isset($conn) && $conn) {
    $rq = @$conn->query("
        SELECT r.*, p.name AS plan_name
        FROM resources r
        LEFT JOIN emergency_plans p ON r.plan_id = p.id
        ORDER BY r.created_at DESC
    ");
    if ($rq) {
        $resources = $rq->fetch_all(MYSQLI_ASSOC);
    } else {
        $rq2 = $conn->query("SELECT * FROM resources ORDER BY created_at DESC");
        if ($rq2) {
            $resources = $rq2->fetch_all(MYSQLI_ASSOC);
        }
    }
}
?>
<!doctype html>

<html
  lang="en"
  class=" layout-navbar-fixed layout-menu-fixed layout-compact "
  dir="ltr"
  data-skin="default"
  data-bs-theme="light"
  data-assets-path="../assets/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>ShockWave</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

    <!-- Algolia -->
    <script src="../assets/vendor/libs/@algolia/autocomplete-js/autocomplete-js.js"></script>

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/pickr/pickr-themes.css" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <!-- endbuild -->

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/mapbox-gl/mapbox-gl.css" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/app-logistics-fleet.css" />

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/vendor/js/template-customizer.js"></script>
    <script src="../assets/js/config.js"></script>

    <style>
      html:not(.layout-footer-fixed) .content-wrapper {
        margin-top: -60px !important;
      }
      
     .mapbox-resource-marker {
    position: relative !important;
    display: inline-flex !important;
    width: 28px !important;
    height: 28px !important;
    padding: 0 !important;
    margin: 0 !important;
    box-sizing: border-box !important;

    justify-content: center !important;
    align-items: center !important;

    background: white;
    border-radius: 999px;
    border: 1px solid rgba(148,163,184,0.4);
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);

    /* Prevent stretching in any parent flex container */
    flex: 0 0 auto !important;
}

.resource-marker {
    position: relative !important;
    display: inline-flex !important;
    width: 28px !important;
    height: 28px !important;
    padding: 0 !important;
    margin: 0 !important;
    box-sizing: border-box !important;

    justify-content: center !important;
    align-items: center !important;

    background: white;
    border-radius: 999px;
    border: 1px solid rgba(148,163,184,0.4);
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);

    /* Prevent stretching in any parent flex container */
    flex: 0 0 auto !important;
}

.mapbox-resource-marker i {
    font-size: 14px !important;
    line-height: 1 !important;
    display: block !important;
}



      .emergency-panel {
        background: #ffffff;
        border-left: 1px solid rgba(15, 23, 42, 0.08);
        overflow: hidden;
        max-height: 100%;
      }

      .form-scroll-container {
        flex: 1;
        overflow-y: auto;
        padding-right: 6px;
      }

      @media (max-width: 991.98px) {
        .emergency-panel {
          border-left: none !important;
          border-top: 1px solid rgba(15, 23, 42, 0.08);
        }
      }

      #map {
        width: 100%;
        height: 100%;
        min-height: 600px;
      }

      .user-location-marker {
        width: 16px;
        height: 16px;
        border-radius: 999px;
        background: #0ea5e9;
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.3);
      }

      .resource-marker {
        background: #ffffff;
        border-radius: 999px;
        padding: 4px 10px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(148, 163, 184, 0.5);
        transform: translateY(-4px);
      }
      .resource-marker i {
        font-size: 18px;
      }
      .resource-marker.resource-hospital i { color: #6366f1; } /* purple */
      .resource-marker.resource-shelter i { color: #6b7280; }  /* gray */
      .resource-marker.resource-food i { color: #f59e0b; }     /* orange */
      .resource-marker.resource-water i { color: #0ea5e9; }    /* blue */
      .resource-marker.resource-camp i { color: #22c55e; }     /* green */
      .resource-marker.resource-other i { color: #4b5563; }

      .status-pill {
        font-size: 11px;
        padding: 2px 10px;
        border-radius: 999px;
      }

      .app-logistics-fleet-wrapper {
        min-height: calc(100vh - 100px);
      }

      /* Resource filter bar on top of map */
      #resource-filter-bar {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 999;
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
      }

      .filter-chip {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        cursor: pointer;
        border: 1px solid #ced4da;
        background-color: #ffffff;
        color: #4b5563;
        transition: 0.15s;
        white-space: nowrap;
      }
      .filter-chip:hover {
        background-color: #f4f4f5;
      }
      .filter-chip.active {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #ffffff;
      }

      small.text-body-secondary span#suggested-plan-label {
        font-weight: 600;
      }
      
    </style>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php include './menu.php'; ?>

        <!-- Layout page -->
        <div class="layout-page">
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 pt-1 pb-1" style="margin-top:40px !important">

              <div class="card overflow-hidden">
                <div class="d-flex app-logistics-fleet-wrapper flex-column flex-lg-row">

                  <!-- MAP COLUMN -->
                  <div class="flex-grow-1 col-lg-8 col-12 position-relative">
                    <div id="map" class="h-100 w-100"></div>

                    <!-- Resource filter chips -->
                    <div id="resource-filter-bar" class="card p-1 shadow-sm">
                      <div class="filter-chip active" data-type="all">All</div>
                      <div class="filter-chip" data-type="hospital">Hospitals</div>
                      <div class="filter-chip" data-type="shelter">Shelters</div>
                      <div class="filter-chip" data-type="food">Food</div>
                      <div class="filter-chip" data-type="water">Water</div>
                      <div class="filter-chip" data-type="camp">Camps</div>
                      <div class="filter-chip" data-type="other">Other</div>
                    </div>
                  </div>

                  <!-- RIGHT PANEL -->
                  <div class="col-lg-4 col-12 emergency-panel p-2 d-flex flex-column">
                    <!-- SCROLL AREA START -->
                    <div class="form-scroll-container">

                      <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                          <h5 class="mb-1">Resource & Emergency Plans</h5>
                          <small class="text-muted">
                            Manage hospitals, shelters, camps & supplies.
                          </small>
                        </div>
                        <span id="plan-status-pill" class="status-pill bg-label-secondary text-secondary-emphasis">
                          Idle
                        </span>
                      </div>

                      <small class="text-body-secondary mb-3 d-block">
                        Click on the map or use your location to place the resource close to the affected area.
                      </small>

                      <hr class="my-2" />

                      <!-- DISASTER -->
                      <label class="form-label mt-1">Linked disaster (optional)</label>
                      <select class="form-select mb-2" id="disaster-id" name="disaster_id" form="resource-form">
                        <option value="">No specific disaster</option>
                        <?php foreach ($disasters as $d): ?>
                          <option value="<?= (int)$d['id'] ?>">
                            <?= htmlspecialchars($d['title']) ?> (<?= htmlspecialchars($d['type']) ?> · Sev <?= (int)$d['severity_level'] ?>)
                          </option>
                        <?php endforeach; ?>
                      </select>

                      <!-- PLAN GROUP -->
                      <label class="form-label mt-2">Emergency plan group</label>
                      <select class="form-select mb-2" id="plan-id" name="plan_id" form="resource-form">
                        <option value="">No plan group</option>
                        <?php foreach ($plans as $p): ?>
                          <option value="<?= (int)$p['id'] ?>">
                            <?= htmlspecialchars($p['name']) ?>
                            <?php if (!empty($p['status']) && $p['status'] !== 'active'): ?>
                              (<?= htmlspecialchars($p['status']) ?>)
                            <?php endif; ?>
                          </option>
                        <?php endforeach; ?>
                      </select>

                      <div class="mb-2">
                        <label class="form-label">New plan name (optional)</label>
                        <input type="text" class="form-control" id="new-plan-name" name="new_plan_name"
                               form="resource-form"
                               placeholder="e.g. North Zone Earthquake Shelter" />
                      </div>

                      <div class="mb-2">
                        <label class="form-label">Plan description (optional)</label>
                        <textarea class="form-control" id="plan-description" name="plan_description"
                                  form="resource-form" rows="2"
                                  placeholder="Describe the goal of this emergency plan group"></textarea>
                      </div>

                      <small class="text-body-secondary d-block mb-2">
                        Suggested plan name:
                        <span id="suggested-plan-label">Select a disaster to see suggestions</span>
                        <button type="button" class="btn btn-sm btn-link p-0 ms-1" id="apply-suggestion-btn">
                          Apply
                        </button>
                      </small>

                      <hr class="my-2" />

                      <!-- RESOURCE TYPE -->
                      <label class="form-label">Resource type</label>
                      <div class="btn-group w-100 mb-3" role="group" aria-label="Resource type 1">
                        <input type="radio" class="btn-check" name="resourceType" id="r-hospital" value="hospital" checked form="resource-form">
                        <label class="btn btn-outline-primary" for="r-hospital">
                          <i class="icon-base ti tabler-building-hospital me-1"></i> Hospital
                        </label>

                        <input type="radio" class="btn-check" name="resourceType" id="r-shelter" value="shelter" form="resource-form">
                        <label class="btn btn-outline-secondary" for="r-shelter">
                          <i class="icon-base ti tabler-home-2 me-1"></i> Shelter
                        </label>
                      </div>

                      <div class="btn-group w-100 mb-3" role="group" aria-label="Resource type 2">
                        <input type="radio" class="btn-check" name="resourceType" id="r-food" value="food" form="resource-form">
                        <label class="btn btn-outline-warning" for="r-food">
                          <i class="icon-base ti tabler-bowl-spoon me-1"></i> Food
                        </label>

                        <input type="radio" class="btn-check" name="resourceType" id="r-water" value="water" form="resource-form">
                        <label class="btn btn-outline-info" for="r-water">
                          <i class="icon-base ti tabler-droplet me-1"></i> Water
                        </label>

                        <input type="radio" class="btn-check" name="resourceType" id="r-camp" value="camp" form="resource-form">
                        <label class="btn btn-outline-success" for="r-camp">
                          <i class="icon-base ti tabler-tent me-1"></i> Camp
                        </label>

                        <input type="radio" class="btn-check" name="resourceType" id="r-other" value="other" form="resource-form">
                        <label class="btn btn-outline-secondary" for="r-other">
                          <i class="icon-base ti tabler-dots me-1"></i> Other
                        </label>
                      </div>

                      <!-- NAME / DESCRIPTION -->
                      <div class="mb-2">
                        <label class="form-label">Resource name</label>
                        <input type="text" class="form-control" id="resource-name" name="name"
                               form="resource-form"
                               placeholder="e.g. Temporary Shelter - School Gym" required />
                      </div>

                      <div class="mb-2">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="resource-description" name="description"
                                  form="resource-form" rows="2"
                                  placeholder="e.g. 40 beds, blankets, basic medical support"></textarea>
                      </div>

                      <!-- CAPACITY + STATUS -->
                      <div class="mb-2">
                        <label class="form-label">Approximate capacity</label>
                        <input type="number" min="0" class="form-control" id="resource-capacity"
                               name="capacity_estimate" form="resource-form"
                               placeholder="Number of people, beds or units" />
                      </div>

                      <label class="form-label">Current status</label>
                      <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="is_full" id="status-available" value="0" checked form="resource-form">
                        <label class="btn btn-outline-success" for="status-available">Available</label>

                        <input type="radio" class="btn-check" name="is_full" id="status-full" value="1" form="resource-form">
                        <label class="btn btn-outline-danger" for="status-full">Full</label>
                      </div>

                      <!-- CONTACT -->
                      <div class="mb-2">
                        <label class="form-label">Contact phone (optional)</label>
                        <input type="text" class="form-control" id="resource-phone" name="contact_phone"
                               form="resource-form" placeholder="+40..." />
                      </div>

                      <!-- LOCATION -->
                      <hr class="my-2" />
                      <label class="form-label">Location</label>
                      <small class="text-body-secondary d-block mb-1">
                        Click on the map to set the resource location or use your current location.
                      </small>

                      <div class="row g-2 mb-2">
                        <div class="col-6">
                          <label class="form-label">Latitude</label>
                          <input type="text" class="form-control" id="coord-lat" name="location_lat"
                                 form="resource-form" readonly required />
                        </div>
                        <div class="col-6">
                          <label class="form-label">Longitude</label>
                          <input type="text" class="form-control" id="coord-lng" name="location_lng"
                                 form="resource-form" readonly required />
                        </div>
                      </div>

                      <button type="button" class="btn btn-outline-secondary w-100 mb-2" id="btn-use-location">
                        📍 Use my current location
                      </button>

                      <!-- AI OPTION (no chat) -->
                      <div class="form-check mt-1 mb-2">
                        <input class="form-check-input" type="checkbox" id="use-ai" name="use_ai"
                               form="resource-form" value="1">
                        <label class="form-check-label" for="use-ai">
                          Let AI refine type & plan when saving (server-side)
                        </label>
                      </div>

                      <div class="mb-2">
                        <strong>Map filter:</strong>
                        <span id="resource-filter-label">Showing all resource types</span>
                      </div>

                    </div>
                    <!-- SCROLL AREA END -->

                    <!-- SAVE FORM/BUTTON -->
                    <form id="resource-form" method="POST" action="save_resource.php">
                      <button type="submit" class="btn btn-success w-100 mt-3" id="save-resource-btn">
                        Save resource
                      </button>
                    </form>

                    <small class="text-body-secondary mt-2 d-block">
                      Existing resources are displayed on the map with the same icons as above.
                      Use the chips on the map to filter by type.
                    </small>
                  </div>
                </div>
              </div>

            </div>
            <!-- / Content -->
          </div>
          <!-- / Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>
      <!-- / Layout container -->
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/theme.js  -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../assets/vendor/libs/pickr/pickr.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/libs/hammer/hammer.js"></script>
    <script src="../assets/vendor/libs/i18n/i18n.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/mapbox-gl/mapbox-gl.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Resource Map & Logic -->
    <script>
      // Mapbox token is loaded from the server environment for GitHub safety.
      mapboxgl.accessToken = <?php echo json_encode(getenv("MAPBOX_ACCESS_TOKEN") ?: "YOUR_MAPBOX_ACCESS_TOKEN"); ?>;

      const map = new mapboxgl.Map({
        container: 'map',
        style: 'mapbox://styles/sebitr/cmiu04p9g002x01qs7fw503qu',
        center: [25.0, 46.0],
        zoom: 5
      });

      map.addControl(new mapboxgl.NavigationControl(), 'top-left');

      let userMarker = null;
      let draftMarker = null;
      let userCoords = null;

      const btnUseLocation = document.getElementById('btn-use-location');
      const latInput = document.getElementById('coord-lat');
      const lngInput = document.getElementById('coord-lng');
      const filterLabel = document.getElementById('resource-filter-label');
      const planStatusPill = document.getElementById('plan-status-pill');

      // Disasters meta for plan suggestions
      const disasters = {};
    <?php foreach ($disasters as $d): ?>
    disasters[<?= (int)$d['id'] ?>] = {
        id: <?= (int)$d['id'] ?>,
        title: <?= json_encode($d['title']) ?>,
        type: <?= json_encode($d['type']) ?>,
        severity: <?= (int)$d['severity_level'] ?>,
        lat: <?= $d['location_lat'] !== null ? floatval($d['location_lat']) : 'null' ?>,
        lng: <?= $d['location_lng'] !== null ? floatval($d['location_lng']) : 'null' ?>
    };
    <?php endforeach; ?>

    // Zoom + show marker when selecting a disaster
    document.getElementById("disaster-id").addEventListener("change", function () {
        const id = this.value;
        if (!id || !disasters[id]) return;
    
        const d = disasters[id];
        showDisasterOnMap(d);
    });


      function updateSuggestedPlanLabel() {
        const select = document.getElementById('disaster-id');
        const span = document.getElementById('suggested-plan-label');
        const id = select.value;
        if (!id || !disasterMeta[id]) {
          span.textContent = 'Select a disaster to see suggestions';
          planStatusPill.textContent = 'Idle';
          planStatusPill.className = 'status-pill bg-label-secondary text-secondary-emphasis';
          return;
        }
        const meta = disasterMeta[id];
        const sev = meta.severity || 1;
        let suggestion;
        if (sev >= 5) {
          suggestion = `Critical Response Plan - ${meta.type.toUpperCase()}`;
        } else if (sev >= 3) {
          suggestion = `Enhanced Support Plan - ${meta.title}`;
        } else {
          suggestion = `Basic Support Plan - ${meta.title}`;
        }
        span.textContent = suggestion;
        planStatusPill.textContent = 'Suggested';
        planStatusPill.className = 'status-pill bg-label-info text-info-emphasis';
      }

      document.getElementById('disaster-id').addEventListener('change', updateSuggestedPlanLabel);
      document.getElementById('apply-suggestion-btn').addEventListener('click', () => {
        const suggestion = document.getElementById('suggested-plan-label').textContent;
        if (!suggestion || /Select a disaster/.test(suggestion)) return;
        document.getElementById('new-plan-name').value = suggestion;
        planStatusPill.textContent = 'Plan ready';
        planStatusPill.className = 'status-pill bg-label-success text-success-emphasis';
      });
      updateSuggestedPlanLabel();

      // Use my location
      btnUseLocation.addEventListener('click', () => {
        if (!navigator.geolocation) {
          alert('Geolocation is not supported.');
          return;
        }
        navigator.geolocation.getCurrentPosition(
          pos => {
            const lng = pos.coords.longitude;
            const lat = pos.coords.latitude;
            userCoords = [lng, lat];

            if (!userMarker) {
              const el = document.createElement('div');
              el.className = 'user-location-marker';
              userMarker = new mapboxgl.Marker({ element: el }).setLngLat(userCoords).addTo(map);
            } else {
              userMarker.setLngLat(userCoords);
            }

            map.easeTo({ center: userCoords, zoom: 14, duration: 800 });

            latInput.value = lat.toFixed(7);
            lngInput.value = lng.toFixed(7);

            placeDraftMarker(lng, lat);
          },
          () => {
            alert('Location permission denied. Click the map instead.');
          },
          { enableHighAccuracy: true, timeout: 8000 }
        );
      });
      
      let disasterMarker = null;

    function showDisasterOnMap(disaster) {
        if (!disaster || disaster.lat === null || disaster.lng === null) return;
    
        // Remove previous
        if (disasterMarker) {
            disasterMarker.remove();
            disasterMarker = null;
        }
    
        // Create marker
        const el = document.createElement("div");
        el.style.width = "22px";
        el.style.height = "22px";
        el.style.background = "#ef4444";
        el.style.borderRadius = "999px";
        el.style.boxShadow = "0 0 8px rgba(239, 68, 68, 0.5)";
        el.style.border = "2px solid white";
    
        disasterMarker = new mapboxgl.Marker({ element: el })
            .setLngLat([disaster.lng, disaster.lat])
            .setPopup(new mapboxgl.Popup({ offset: 10 }).setText(disaster.title))
            .addTo(map);
    
        // Move map to disaster
        map.easeTo({
            center: [disaster.lng, disaster.lat],
            zoom: 10,
            duration: 800
        });
    }


      // Map click sets location
      map.on('click', e => {
        const lng = e.lngLat.lng;
        const lat = e.lngLat.lat;
        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);
        placeDraftMarker(lng, lat);
      });

      function getSelectedResourceType() {
        const el = document.querySelector('input[name="resourceType"]:checked');
        return el ? el.value : 'other';
      }

      function createResourceMarkerElement(type) {
    const wrapper = document.createElement('div');
    wrapper.className = 'mapbox-resource-marker resource-' + type;

    const icon = document.createElement('i');
    icon.className = getIconClassForType(type);
    wrapper.appendChild(icon);

    return wrapper;
}


      function placeDraftMarker(lng, lat) {
        const type = getSelectedResourceType();
        if (!draftMarker) {
          const el = createResourceMarkerElement(type);
          draftMarker = new mapboxgl.Marker({ element: el })
            .setLngLat([lng, lat])
            .addTo(map);
        } else {
          const el = draftMarker.getElement();
          el.className = 'resource-marker resource-' + type;
          const i = el.querySelector('i');
          if (i) i.className = getIconClassForType(type) + ' me-0';
          draftMarker.setLngLat([lng, lat]);
        }
      }

      // Update draft marker icon when type changes
      document.querySelectorAll('input[name="resourceType"]').forEach(radio => {
        radio.addEventListener('change', () => {
          if (!draftMarker) return;
          const type = getSelectedResourceType();
          const el = draftMarker.getElement();
          el.className = 'resource-marker resource-' + type;
          const i = el.querySelector('i');
          if (i) i.className = getIconClassForType(type) + ' me-0';
        });
      });

      function getIconClassForType(type) {
        switch (type) {
          case 'hospital': return 'icon-base ti tabler-building-hospital';
          case 'shelter':  return 'icon-base ti tabler-home-2';
          case 'food':     return 'icon-base ti tabler-bowl-spoon';
          case 'water':    return 'icon-base ti tabler-droplet';
          case 'camp':     return 'icon-base ti tabler-tent';
          default:         return 'icon-base ti tabler-dots';
        }
      }

      // Existing resources from PHP
      const resources = <?=
        json_encode($resources, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_NUMERIC_CHECK);
      ?> || [];

      let resourceMarkers = [];

      function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return text.toString()
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
      }

      function loadResourceMarkers() {
        resources.forEach(r => {
          if (r.location_lat == null || r.location_lng == null) return;
          const lat = parseFloat(r.location_lat);
          const lng = parseFloat(r.location_lng);
          if (Number.isNaN(lat) || Number.isNaN(lng)) return;

          const type = r.type || 'other';

          const el = createResourceMarkerElement(type);
          const m = new mapboxgl.Marker({ element: el })
            .setLngLat([lng, lat])
            .addTo(map);

          const statusText = (String(r.is_full) === '1') ? 'FULL' : 'Available';
          const planText = r.plan_name ? escapeHtml(r.plan_name) : '–';
          const capText = (r.capacity_estimate !== null && r.capacity_estimate !== undefined)
            ? r.capacity_estimate
            : 'n/a';

          const popupHtml = `
            <strong>${escapeHtml(r.name || '')}</strong><br/>
            Type: ${escapeHtml(type)}<br/>
            Plan: ${planText}<br/>
            Status: ${statusText}<br/>
            Capacity: ${capText}<br/>
            <small>${escapeHtml(r.description || '')}</small>
          `;

          const popup = new mapboxgl.Popup({ offset: 12 }).setHTML(popupHtml);
          m.setPopup(popup);

          resourceMarkers.push({ marker: m, type });
        });
      }

      function applyResourceFilter(type) {
        resourceMarkers.forEach(obj => {
          if (type === 'all' || obj.type === type) {
            obj.marker.addTo(map);
          } else {
            obj.marker.remove();
          }
        });
        if (type === 'all') {
          filterLabel.textContent = 'Showing all resource types';
        } else {
          filterLabel.textContent = `Showing only ${type} resources`;
        }
      }

      document.querySelectorAll('#resource-filter-bar .filter-chip').forEach(chip => {
        chip.addEventListener('click', () => {
          document.querySelectorAll('#resource-filter-bar .filter-chip')
            .forEach(c => c.classList.remove('active'));
          chip.classList.add('active');
          applyResourceFilter(chip.dataset.type);
        });
      });

      map.on('load', () => {
        loadResourceMarkers();
        applyResourceFilter('all');
      });
    </script>
  </body>
</html>
