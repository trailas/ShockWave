<?php
// Emergency Dispatch page using Vuexy layout + menu includes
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

    <meta name="description" content="" />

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

    <!-- Algolia (same as other Vuexy pages) -->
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

    <!-- Page CSS (reuse logistics layout) -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/app-logistics-fleet.css" />

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/vendor/js/template-customizer.js"></script>
    <script src="../assets/js/config.js"></script>

    <style>
    html:not(.layout-footer-fixed) .content-wrapper {
    margin-top: -60px !important;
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

      .logistics-car-marker {
        background: #ffffff;
        border-radius: 999px;
        padding: 4px 6px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .logistics-car-marker i {
        font-size: 20px;
      }

      .status-pill {
        font-size: 11px;
        padding: 2px 10px;
        border-radius: 999px;
      }

      .conditional-section.d-none {
        display: none !important;
      }
      
      .app-logistics-fleet-wrapper {
          min-height: calc(100vh - 100px);  /* Adjust top bar height */
        }


    /* Chat inside the right sidebar */
    /* Smaller, compact chat container */
    #sidebar-chat {
      flex-grow: 0 !important;        /* prevent stretching */
    }
    
    .sidebar-chat-box {
      background: #f8f9fa;
      border: 1px solid #ddd;
      border-radius: 6px;
      padding: 8px;
      overflow-y: auto;
      height: 80px;                   /* << smaller chat box */
      max-height: 80px;               /* keep it fixed */
    }
    
    /* Even smaller messages */
    .chat-message {
      margin-bottom: 4px;
      font-size: 13px;                /* smaller text */
      line-height: 1.2;
    }
    
    /* Even more compact header */
    #sidebar-chat h6 {
      font-size: 14px;
      margin-bottom: 4px;
    }
    
    
    .chat-message.user {
      text-align: right;
      color: #0d6efd;
    }
    
    .chat-message.bot {
      text-align: left;
      color: #444;
    }
    
    /* Fix Vuexy select caret alignment */
    .form-select {
        padding-right: 2.2rem !important; /* give more space for the caret */
        background-position:
            right 0.85rem center !important; /* move caret inward & center vertically */
        background-size: 16px !important;   /* cleaner, sharper arrow */
        height: 46px !important;            /* consistent field height */
        display: flex;
        align-items: center;
    }
    
    /* Ensure text aligns vertically */
    .form-select:not([multiple]):not([size]) {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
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
                <!-- Wrapper (same class as logistics page) -->
                <div class="d-flex app-logistics-fleet-wrapper flex-column flex-lg-row">
                  <!-- MAP -->
                  <div class="flex-grow-1 col-lg-8 col-12 position-relative">
                    <div id="map" class="h-100 w-100"></div>
                  </div>

                  <!-- RIGHT PANEL -->
                    <div class="col-lg-4 col-12 emergency-panel p-2 d-flex flex-column">
                    
                      <!-- SCROLL AREA START -->
                      <div class="form-scroll-container">
                    
                        <div class="d-flex justify-content-between align-items-start mb-2">
                          <div>
                            <h5 class="mb-1">Send Emergency Units</h5>
                            <small class="text-muted">
                              Incident #<span id="incident-id">1001</span>
                            </small>
                          </div>
                          <span id="status-pill" class="status-pill bg-label-secondary text-secondary-emphasis">
                            Idle
                          </span>
                        </div>
                    
                        <small class="text-body-secondary mb-3 d-block">
                          Your location is required. Authorities see full operational data, but you only see
                          your position and the unit assigned to your request.
                        </small>
                    
                        <hr class="my-3" />
                    
                        <!-- Unit type -->
                        <label class="form-label mt-1">What type of unit do you need?</label>
                        <div class="btn-group w-100 mb-3" role="group">
                          <input type="radio" class="btn-check" name="unitType" id="u-police" value="police" checked>
                          <label class="btn btn-outline-primary" for="u-police">
                            <i class="icon-base ti tabler-shield-lock me-1"></i> Police
                          </label>
                    
                          <input type="radio" class="btn-check" name="unitType" id="u-fire" value="fire">
                          <label class="btn btn-outline-danger" for="u-fire">
                            <i class="icon-base ti tabler-flame me-1"></i> Fire
                          </label>
                    
                          <input type="radio" class="btn-check" name="unitType" id="u-amb" value="ambulance">
                          <label class="btn btn-outline-success" for="u-amb">
                            <i class="icon-base ti tabler-heartbeat me-1"></i> Ambulance
                          </label>
                        </div>
                    
                        <!-- Incident type -->
                        <label class="form-label">Type of emergency</label>
                        <select class="form-select mb-3" id="incident-type">
                          <option value="assault">Assault</option>
                          <option value="mass-shooting">Mass shooting</option>
                          <option value="fire">Fire</option>
                          <option value="flooding">Flooding</option>
                          <option value="medical">Medical emergency</option>
                          <option value="traffic">Traffic accident</option>
                        </select>
                    
                        <!-- Description -->
                        <label class="form-label">Describe what is happening</label>
                        <textarea id="incident-description" class="form-control mb-3" rows="2"
                          placeholder="Short description for authorities"></textarea>
                    
                        <!-- Victims -->
                        <label class="form-label">How many people are injured?</label>
                        <div class="btn-group w-100 mb-3" role="group">
                          <input type="radio" class="btn-check" name="victims" id="v0" value="0" checked>
                          <label class="btn btn-outline-secondary" for="v0">None</label>
                    
                          <input type="radio" class="btn-check" name="victims" id="v1" value="1-4">
                          <label class="btn btn-outline-secondary" for="v1">1–4</label>
                    
                          <input type="radio" class="btn-check" name="victims" id="v2" value="5-9">
                          <label class="btn btn-outline-secondary" for="v2">5–9</label>
                    
                          <input type="radio" class="btn-check" name="victims" id="v3" value="10+">
                          <label class="btn btn-outline-secondary" for="v3">Over 10</label>
                        </div>
                    
                        <!-- Aggressors -->
                        <div id="aggressors-section" class="conditional-section mb-3">
                          <label class="form-label">How many aggressors are involved?</label>
                          <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="aggr" id="a1" value="single" checked>
                            <label class="btn btn-outline-secondary" for="a1">Single</label>
                    
                            <input type="radio" class="btn-check" name="aggr" id="a2" value="2-4">
                            <label class="btn btn-outline-secondary" for="a2">2–4</label>
                    
                            <input type="radio" class="btn-check" name="aggr" id="a3" value="5-9">
                            <label class="btn btn-outline-secondary" for="a3">5–9</label>
                    
                            <input type="radio" class="btn-check" name="aggr" id="a4" value="10+">
                            <label class="btn btn-outline-secondary" for="a4">10+</label>
                          </div>
                        </div>
                    
                        <!-- Fire -->
                        <div id="fire-section" class="conditional-section mb-3 d-none">
                          <label class="form-label">Estimated size of the fire</label>
                          <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="fireSize" id="f-small" value="Small" checked>
                            <label class="btn btn-outline-secondary" for="f-small">Small</label>
                    
                            <input type="radio" class="btn-check" name="fireSize" id="f-medium" value="Medium">
                            <label class="btn btn-outline-secondary" for="f-medium">Medium</label>
                    
                            <input type="radio" class="btn-check" name="fireSize" id="f-large" value="Large">
                            <label class="btn btn-outline-secondary" for="f-large">Large</label>
                    
                            <input type="radio" class="btn-check" name="fireSize" id="f-out" value="Out of control">
                            <label class="btn btn-outline-secondary" for="f-out">Out of Control</label>
                          </div>
                        </div>
                    
                        <!-- Flood -->
                        <div id="flood-section" class="conditional-section mb-3 d-none">
                          <label class="form-label">How severe is the flooding?</label>
                          <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="floodSeverity" id="fl-minor" value="Minor" checked>
                            <label class="btn btn-outline-secondary" for="fl-minor">Minor</label>
                    
                            <input type="radio" class="btn-check" name="floodSeverity" id="fl-moderate" value="Moderate">
                            <label class="btn btn-outline-secondary" for="fl-moderate">Moderate</label>
                    
                            <input type="radio" class="btn-check" name="floodSeverity" id="fl-significant" value="Significant">
                            <label class="btn btn-outline-secondary" for="fl-significant">Significant</label>
                    
                            <input type="radio" class="btn-check" name="floodSeverity" id="fl-severe" value="Severe">
                            <label class="btn btn-outline-secondary" for="fl-severe">Severe</label>
                          </div>
                        </div>
                    
                        <!-- Traffic -->
                        <div id="traffic-section" class="conditional-section mb-3 d-none">
                          <label class="form-label">How many vehicles are involved?</label>
                          <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="trafficVehicles" id="tv-1" value="1 vehicle" checked>
                            <label class="btn btn-outline-secondary" for="tv-1">1 vehicle</label>
                    
                            <input type="radio" class="btn-check" name="trafficVehicles" id="tv-2-3" value="2-3 vehicles">
                            <label class="btn btn-outline-secondary" for="tv-2-3">2–3 vehicles</label>
                    
                            <input type="radio" class="btn-check" name="trafficVehicles" id="tv-4plus" value="4+ vehicles">
                            <label class="btn btn-outline-secondary" for="tv-4plus">4+ vehicles</label>
                          </div>
                        </div>
                    
                        <!-- Danger -->
                        <label class="form-label">Danger level</label>
                        <input type="range" class="form-range" min="1" max="5" id="danger-level" value="3">
                        <small class="text-muted" id="danger-label">3 / Medium</small>
                    
                        <!-- Manual location -->
                        <div class="form-check mt-3 mb-2">
                          <input class="form-check-input" type="checkbox" id="manual-location">
                          <label class="form-check-label" for="manual-location">
                            I do not want to use my current location. I will choose it manually.
                          </label>
                        </div>
                    
                        <hr class="my-3" />
                    
                        <!-- Status -->
                        <div class="mb-1">
                          <strong>Status:</strong>
                          <span id="dispatch-status">Waiting for your request</span>
                        </div>
                        <div class="mb-1">
                          <strong>Assigned unit:</strong>
                          <span id="assigned-unit">–</span>
                        </div>
                        <div class="mb-3">
                          <strong>ETA:</strong>
                          <span id="eta-label">–</span>
                        </div>
                    
                      </div>
                      <!-- SCROLL AREA END -->
                    
                      <!-- SEND BUTTON -->
                      <button type="button" class="btn btn-success w-100 mt-3" id="deploy-button">
                        Send units
                      </button>
                      
                      <!-- SIDEBAR CHAT SECTION -->
                        <div id="sidebar-chat" class="d-flex flex-column mt-3 flex-grow-1">
                        
                          <h6 class="mb-2">Emergency Support Chat</h6>
                        
                          <div id="chat-box" class="flex-grow-1 sidebar-chat-box">
                              <div class="chat-message bot">
                                👋 Hello, I’m here with you. Tell me what’s happening.
                              </div>
                          </div>
                        
                          <div class="d-flex mt-2">
                            <input type="text" id="chat-input" class="form-control me-2"
                                   placeholder="Type your message…" />
                            <button class="btn btn-primary" id="chat-send">Send</button>
                          </div>
                        
                        </div>
                        <!-- END CHAT -->

                    
                      <small class="text-body-secondary mt-2 d-block">
                        If location access is blocked, click on the map to set your position.
                      </small>
                    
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

    <!-- Emergency Dispatch JS -->
    <script>
      // Mapbox token is loaded from the server environment for GitHub safety.
      mapboxgl.accessToken = <?php echo json_encode(getenv("MAPBOX_ACCESS_TOKEN") ?: "YOUR_MAPBOX_ACCESS_TOKEN"); ?>;

      const map = new mapboxgl.Map({
        container: "map",
        style: "mapbox://styles/mapbox/light-v11",
        center: [0, 0], // will jump to user or manual location
        zoom: 2
      });

      map.addControl(new mapboxgl.NavigationControl(), "top-left");

      let mapLoaded = false;
      map.on("load", () => {
        mapLoaded = true;
      });
      
      function saveDispatchState(state) {
  localStorage.setItem("activeDispatch", JSON.stringify(state));
}

function loadDispatchState() {
  const data = localStorage.getItem("activeDispatch");
  return data ? JSON.parse(data) : null;
}

function clearDispatchState() {
  localStorage.removeItem("activeDispatch");
}

      
      // ----------------------------------
// RESTORE PREVIOUS DISPATCH
// ----------------------------------
window.addEventListener("load", () => {
  const saved = loadDispatchState();
  if (!saved) return;

  console.log("Restoring dispatch:", saved);

  userLocation = saved.userLocation;
  setUserLocation(userLocation[0], userLocation[1], { fromManualClick: false });

  assignedSpan.textContent = `${saved.unitId} (${saved.unitType})`;
  incidentIdSpan.textContent = saved.incidentId;

  statusSpan.textContent = "Restoring previous session…";
  setStatusPill("Restored", "info");

  map.on("load", () => {
  if (saved.route) addOrUpdateRouteLine(saved.route);
});


  // Restore unit marker
  const el = document.createElement("div");
  el.className = "logistics-car-marker";
  el.innerHTML = '<i class="icon-base ti tabler-car"></i>';
  carMarker = new mapboxgl.Marker({ element: el })
    .setLngLat(saved.unitCoords)
    .addTo(map);

  setTimeout(() => {
    statusSpan.textContent = "Unit is still on the way";
    setStatusPill("On the way", "primary");
  }, 500);
});


      // USER LOCATION
      let userLocation = null;   // [lng, lat]
      let userMarker = null;

      // Authority units – generated ONLY after we know user location
      let authorityUnits = [];
      let unitsInitialized = false;
      let unitsOrigin = null; // where they were generated from

      const incidentIdSpan = document.getElementById("incident-id");
      const statusSpan = document.getElementById("dispatch-status");
      const statusPill = document.getElementById("status-pill");
      const assignedSpan = document.getElementById("assigned-unit");
      const etaSpan = document.getElementById("eta-label");
      const deployBtn = document.getElementById("deploy-button");
      const manualLocationCheckbox = document.getElementById("manual-location");
      const incidentTypeSelect = document.getElementById("incident-type");

      const dangerInput = document.getElementById("danger-level");
      const dangerLabel = document.getElementById("danger-label");

      const aggressorsSection = document.getElementById("aggressors-section");
      const fireSection = document.getElementById("fire-section");
      const floodSection = document.getElementById("flood-section");
      const trafficSection = document.getElementById("traffic-section");

      let incidentCounter = 1001;

      let routeSourceId = "dispatch-route";
      let routeLayerId = "dispatch-route-line";
      let carMarker = null;
      let animationFrameId = null;

      function setStatusPill(text, variant) {
        statusPill.textContent = text;
        statusPill.className = `status-pill bg-label-${variant} text-${variant}-emphasis`;
      }

      function setUserLocation(lng, lat, { fromManualClick = false } = {}) {
        userLocation = [lng, lat];

        if (!userMarker) {
          const el = document.createElement("div");
          el.className = "user-location-marker";
          userMarker = new mapboxgl.Marker({ element: el })
            .setLngLat(userLocation)
            .addTo(map);
        } else {
          userMarker.setLngLat(userLocation);
        }

        map.easeTo({ center: userLocation, zoom: 14, duration: 800 });

        // Generate units:
        // - If units not initialized yet -> generate once
        // - If user explicitly chose manual location -> regenerate around new center
        if (!unitsInitialized) {
          generateAuthorityUnitsAround(userLocation);
        } else if (manualLocationCheckbox.checked && fromManualClick) {
          generateAuthorityUnitsAround(userLocation, true);
        }
      }
      
// -------------------------------------
// SIDEBAR CHATGPT SUPPORT CHAT
// -------------------------------------

const chatBox = document.getElementById("chat-box");
const chatInput = document.getElementById("chat-input");
const chatSend = document.getElementById("chat-send");

function addChatMessage(text, sender = "bot") {
  const div = document.createElement("div");
  div.className = "chat-message " + sender;
  div.textContent = text;

  chatBox.appendChild(div);
  chatBox.scrollTop = chatBox.scrollHeight;
}

async function callChatGPT(message) {
  try {
    const res = await fetch("api_chat.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ message })
    });

    const data = await res.json();
    return data.choices[0].message.content;

  } catch (err) {
    return "Connection error. Stay calm — I'm still here with you.";
  }
}

chatSend.addEventListener("click", async () => {
  const msg = chatInput.value.trim();
  if (!msg) return;

  addChatMessage(msg, "user");
  chatInput.value = "";

  addChatMessage("Typing...", "bot");
  const messages = document.querySelectorAll(".chat-message.bot");
  const typingMsg = messages[messages.length - 1];

  typingMsg.textContent = await callChatGPT(msg);
});

chatInput.addEventListener("keypress", (e) => {
  if (e.key === "Enter") chatSend.click();
});



// Handle chat send
chatSend.addEventListener("click", async () => {
  const msg = chatInput.value.trim();
  if (!msg) return;

  // User message
  addChatMessage(msg, "user");
  chatInput.value = "";

  // Temporary bot message
  addChatMessage("Typing...", "bot");
  const allMessages = document.querySelectorAll(".chat-message.bot");
  const typingBubble = allMessages[allMessages.length - 1];

  // Call API for real response
  const reply = await callChatGPT(msg);

  // Replace "Typing..." with real message
  typingBubble.textContent = reply;
});

// Allow Enter key
chatInput.addEventListener("keypress", (e) => {
  if (e.key === "Enter") chatSend.click();
});


      // Generate multiple units of each type around the user (1–10 km)
      async function registerUnitInDB(unit) {
        const res = await fetch("save_unit.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: new URLSearchParams({
                type: unit.type,
                lat: unit.coords[1],
                lng: unit.coords[0]
            })
        });
    
        const data = await res.json();
        if (data.success) {
            unit.realId = data.unit_id;
        }
    }
    
    function generateAuthorityUnitsAround(center, force = false) {
        if (unitsInitialized && !force) return;
    
        authorityUnits = [];
        const [lng, lat] = center;
    
        function randomUnit(idPrefix, type, count) {
            for (let i = 1; i <= count; i++) {
                const distanceKm = 1 + Math.random() * 9;
                const distanceM = distanceKm * 1000;
                const angle = Math.random() * Math.PI * 2;
    
                const earthRadius = 6378137;
                const dLat = (distanceM * Math.cos(angle)) / earthRadius;
                const dLng = (distanceM * Math.sin(angle)) / (earthRadius * Math.cos((lat * Math.PI) / 180));
    
                const newLat = lat + (dLat * 180) / Math.PI;
                const newLng = lng + (dLng * 180) / Math.PI;
    
                const unit = {
                    id: `${idPrefix}-${i}`,
                    type: type,
                    coords: [newLng, newLat]
                };
    
                authorityUnits.push(unit);
                registerUnitInDB(unit);
            }
        }
    
        randomUnit("POL", "police", 4);
        randomUnit("FIRE", "fire", 3);
        randomUnit("AMB", "ambulance", 3);
    
        unitsInitialized = true;
        unitsOrigin = center.slice();
    }


      // Try browser geolocation
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          (pos) => {
            // Only use geolocation if manual location not forced
            if (!manualLocationCheckbox.checked) {
              setUserLocation(pos.coords.longitude, pos.coords.latitude);
            }
          },
          () => {
            statusSpan.innerText = "Location permission denied. Click on the map to set your position.";
          },
          { enableHighAccuracy: true, timeout: 8000 }
        );
      }

      // Manual location toggle
      manualLocationCheckbox.addEventListener("change", () => {
        if (manualLocationCheckbox.checked) {
          statusSpan.textContent = "Manual location mode enabled. Click on the map to choose your location.";
        } else {
          statusSpan.textContent = "Waiting for your request";
        }
      });

      // Map click: always allowed, but especially used when manual-location is on
      map.on("click", (e) => {
          // Only allow clicking to change location if manual mode is enabled
          if (!manualLocationCheckbox.checked) return;
        
          setUserLocation(e.lngLat.lng, e.lngLat.lat, { fromManualClick: true });
          statusSpan.textContent = "Manual location selected.";
        });


      function getSelectedRadio(name) {
        const el = document.querySelector(`input[name="${name}"]:checked`);
        return el ? el.value : null;
      }

      function dangerLabelFromValue(value) {
        const v = Number(value);
        if (v <= 2) return `${v} / Low`;
        if (v === 3) return `${v} / Medium`;
        if (v === 4) return `${v} / High`;
        return `${v} / Critical`;
      }

      dangerLabel.textContent = dangerLabelFromValue(dangerInput.value);
      dangerInput.addEventListener("input", () => {
        dangerLabel.textContent = dangerLabelFromValue(dangerInput.value);
      });

      function distance(a, b) {
        const dx = a[0] - b[0];
        const dy = a[1] - b[1];
        return Math.sqrt(dx * dx + dy * dy);
      }

      function findNearestUnit(type, target) {
        let best = null;
        let bestDist = Infinity;
        for (const u of authorityUnits) {
          if (u.type !== type) continue;
          const d = distance(u.coords, target);
          if (d < bestDist) {
            bestDist = d;
            best = u;
          }
        }
        return best;
      }

      function addOrUpdateRouteLine(coords) {
        const data = {
          type: "Feature",
          geometry: { type: "LineString", coordinates: coords }
        };

        if (!map.getSource(routeSourceId)) {
          map.addSource(routeSourceId, { type: "geojson", data });

          map.addLayer({
            id: routeLayerId,
            type: "line",
            source: routeSourceId,
            layout: { "line-cap": "round", "line-join": "round" },
            paint: {
              "line-width": 4,
              "line-color": "#2563eb",
              "line-opacity": 0.85
            }
          });
        } else {
          map.getSource(routeSourceId).setData(data);
        }
      }

      async function requestRoute(start, end) {
        const url = `https://api.mapbox.com/directions/v5/mapbox/driving/${start[0]},${start[1]};${end[0]},${end[1]}?geometries=geojson&overview=full&access_token=${mapboxgl.accessToken}`;
        const res = await fetch(url);
        if (!res.ok) throw new Error("Directions API error: " + res.status);
        const json = await res.json();
        if (!json.routes || !json.routes.length) throw new Error("No route found");
        return json.routes[0];
      }

      function startRouteAnimation(unit, destCoords, route) {
        const coords = route.geometry.coordinates;
        if (!coords || coords.length < 2) throw new Error("Invalid route geometry");

        addOrUpdateRouteLine(coords);

        const startCoords = unit.coords.slice();

        if (!carMarker) {
          const el = document.createElement("div");
          el.className = "logistics-car-marker";
          el.innerHTML = '<i class="icon-base ti tabler-car"></i>'; // Vuexy car icon
          carMarker = new mapboxgl.Marker({ element: el })
            .setLngLat(startCoords)
            .addTo(map);
        } else {
          carMarker.setLngLat(startCoords).addTo(map);
        }

        const realDuration = route.duration || 240; // seconds
        const animationDuration = Math.max(30, realDuration / 8); // compressed for demo

        const startTime = performance.now();
        if (animationFrameId) cancelAnimationFrame(animationFrameId);

        function animate(now) {
          const elapsedSec = (now - startTime) / 1000;
          let t = elapsedSec / animationDuration;
          if (t > 1) t = 1;

          const steps = coords.length - 1;
          const routePos = t * steps;
          const idx = Math.floor(routePos);
          const frac = routePos - idx;

          const c0 = coords[idx] || coords[0];
          const c1 = coords[idx + 1] || coords[coords.length - 1];

          const lng = c0[0] + (c1[0] - c0[0]) * frac;
          const lat = c0[1] + (c1[1] - c0[1]) * frac;

          carMarker.setLngLat([lng, lat]);

          const remaining = Math.max(0, animationDuration - elapsedSec);
          const rMin = Math.floor(remaining / 60);
          const rSec = Math.floor(remaining % 60);
          etaSpan.textContent = `${rMin}:${rSec.toString().padStart(2, "0")}`;

          if (t < 1) {
            statusSpan.textContent = "Unit is on the way";
            setStatusPill("On the way", "primary");
            animationFrameId = requestAnimationFrame(animate);
          } else {
            // ARRIVED
            statusSpan.textContent = "Unit has arrived at your location";
            setStatusPill("Arrived", "success");
            etaSpan.textContent = "0:00";
            deployBtn.disabled = false;
            deployBtn.textContent = "Send units";

            // 🚨 Update unit position so next dispatch uses its new location
            unit.coords = destCoords.slice();
          }
        }

        animationFrameId = requestAnimationFrame(animate);

        // Fit map to route + user
        const bounds = new mapboxgl.LngLatBounds();
        coords.forEach((c) => bounds.extend(c));
        if (userLocation) bounds.extend(userLocation);
        map.fitBounds(bounds, { padding: 80, duration: 800 });
      }

      // Dynamic form sections
      function updateIncidentSections() {
        const t = incidentTypeSelect.value;

        // Hide all conditional sections first
        aggressorsSection.classList.add("d-none");
        fireSection.classList.add("d-none");
        floodSection.classList.add("d-none");
        trafficSection.classList.add("d-none");

        if (t === "assault" || t === "mass-shooting") {
          aggressorsSection.classList.remove("d-none");
        } else if (t === "fire") {
          fireSection.classList.remove("d-none");
        } else if (t === "flooding") {
          floodSection.classList.remove("d-none");
        } else if (t === "traffic") {
          trafficSection.classList.remove("d-none");
        }
        // Medical: victims only, nothing else
      }

      incidentTypeSelect.addEventListener("change", updateIncidentSections);
      // Initial state
      updateIncidentSections();


      deployBtn.addEventListener("click", () => {
        if (!mapLoaded) {
          alert("Map is still loading. Please try again in a moment.");
          return;
        }

        if (!userLocation) {
          alert("We need your location. Allow geolocation or click on the map to set where you are.");
          return;
        }

        if (!unitsInitialized || authorityUnits.length === 0) {
          // in case user checked manual first and never clicked map
          generateAuthorityUnitsAround(userLocation, true);
        }

        const unitType = getSelectedRadio("unitType");
        const victims = getSelectedRadio("victims");
        const aggressors = getSelectedRadio("aggr");
        const fireSize = getSelectedRadio("fireSize");
        const floodSeverity = getSelectedRadio("floodSeverity");
        const trafficVehicles = getSelectedRadio("trafficVehicles");
        const incidentType = incidentTypeSelect.value;
        const description = document.getElementById("incident-description").value;
        const dangerLevel = dangerInput.value;

        incidentCounter++;
        incidentIdSpan.textContent = incidentCounter;

        // Reset previous animation/route
        if (animationFrameId) {
          cancelAnimationFrame(animationFrameId);
          animationFrameId = null;
        }
        if (map.getSource(routeSourceId)) {
          map.removeLayer(routeLayerId);
          map.removeSource(routeSourceId);
        }
        if (carMarker) {
          carMarker.remove();
        }

        deployBtn.disabled = true;
        deployBtn.textContent = "Sending request...";
        statusSpan.textContent = "Sending request to authorities...";
        setStatusPill("Sending", "secondary");
        assignedSpan.textContent = "–";
        etaSpan.textContent = "–";

        // Realistic approval delay 5–12 seconds
        const approvalDelay = 5000 + Math.random() * 7000;

        setTimeout(() => {
          (async () => {
            statusSpan.textContent = "Awaiting authority approval...";
            setStatusPill("Pending", "warning");

            const unit = findNearestUnit(unitType, userLocation);
            if (!unit) {
              alert("No units of this type are available in the demo.");
              deployBtn.disabled = false;
              deployBtn.textContent = "Send units";
              statusSpan.textContent = "No unit available";
              setStatusPill("Error", "danger");
              return;
            }

            assignedSpan.textContent = `${unit.id} (${unit.type})`;
            saveDispatchState({
              unitId: unit.id,
              unitType: unit.type,
              unitCoords: unit.coords,
              userLocation: userLocation,
              incidentId: incidentCounter,
              status: "assigned"
            });

            statusSpan.textContent = "Request accepted. Unit assigned.";
            setStatusPill("Accepted", "info");
            deployBtn.textContent = "Unit dispatched...";

            try {
              statusSpan.textContent = "Calculating safest route...";
              const route = await requestRoute(unit.coords, userLocation);
              saveDispatchState({
                  unitId: unit.id,
                  unitType: unit.type,
                  unitCoords: unit.coords,
                  userLocation: userLocation,
                  route: route.geometry.coordinates,
                  incidentId: incidentCounter,
                  status: "enroute"
                });

              statusSpan.textContent = "Unit is leaving the station";
              setStatusPill("Dispatched", "primary");

              startRouteAnimation(unit, userLocation, route);

              // Here you can POST to backend, for now log in console
              // SAVE TO DATABASE
            fetch("save_dispatch_event.php", {
              method: "POST",
              headers: { "Content-Type": "application/x-www-form-urlencoded" },
              body: new URLSearchParams({
                incidentType,
                description,
                assignedUnit: unit.id,
                victims,
                aggressors: (incidentType === "assault" || incidentType === "mass-shooting") ? aggressors : "",
                fireSize: (incidentType === "fire") ? fireSize : "",
                floodSeverity: (incidentType === "flooding") ? floodSeverity : "",
                trafficVehicles: (incidentType === "traffic") ? trafficVehicles : "",
                dangerLevel,
                lat: userLocation[1],
                lng: userLocation[0]
              })
            })
            .then(res => res.json())
            .then(data => console.log("DB SAVE RESPONSE:", data))
            .catch(err => console.error("DB SAVE ERROR:", err));

            } catch (err) {
              console.error(err);
              statusSpan.textContent = "Unable to calculate route.";
              setStatusPill("Error", "danger");
              deployBtn.disabled = false;
              deployBtn.textContent = "Send units";
            }
          })();
        }, approvalDelay);
      });

    </script>
  </body>
</html>
