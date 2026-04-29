<!DOCTYPE html>
<html lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-skin="default"
  data-bs-theme="light"
  data-assets-path="../assets/"
  data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>ShockWave</title>

  <!-- Vuexy Core CSS -->
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

  <!-- Icon Fonts -->
  <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

  <!-- MAPBOX CSS -->
  <link href='https://api.mapbox.com/mapbox-gl-js/v3.1.2/mapbox-gl.css' rel='stylesheet' />

  <!-- Filters Panel Styling -->
  <style>
    body { overflow: hidden; }

    #map {
      width: calc(100% - 260px); /* subtract menu width */
      height: 100vh;
      position: absolute;
      top: 0;
      right: 0;
    }

    #filters {
    position: absolute;
    bottom: 120px; /* was 25px */
    right: 25px;
    z-index: 9999;
    width: 280px;
}

    
    .info-card {
      background:white;
      padding:10px 14px;
      border-radius:8px;
      cursor:pointer;
      min-width:160px;
      border:1px solid #ddd;
      transition:0.2s;
    }

    .info-card:hover {
      background:#f5f5f5;
      transform: translateY(-2px);
    }

    .info-card h6 {
      margin:0;
      font-size:14px;
      font-weight:600;
    }

    .info-card p {
      margin:0;
      font-size:13px;
      opacity:0.9;
    }
    
    /* Stylish ShockWave Popup */
    .mapboxgl-popup {
        max-width: 320px !important;
        font-family: 'Public Sans', sans-serif;
    }
    
    .mapboxgl-popup-content {
        background: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 6px 22px rgba(0,0,0,0.18);
        border-left: 5px solid #6A5DF6; /* ShockWave purple accent */
    }
    
    .mapboxgl-popup-close-button {
        font-size: 20px;
        color: #444 !important;
        padding: 4px 8px;
    }
    
    .popup-title {
        font-size: 19px;
        font-weight: 700;
        color: #2a2a2a;
        margin-bottom: 6px;
    }
    
    .popup-subtitle {
        font-size: 15px;
        font-weight: 500;
        color: #6A5DF6; /* purple */
        margin-bottom: 12px;
    }
    
    .popup-text {
        font-size: 14px;
        color: #444;
        margin: 6px 0;
    }
    
    .popup-label {
        font-weight: 600;
        color: #333;
    }
    
    .popup-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        margin-top: 4px;
    }
    
    .popup-badge.low {
        background: #6cbb5a;
    }
    .popup-badge.medium {
        background: #ff9900;
    }
    .popup-badge.high {
        background: #e63946;
    }


    /* Small PNG markers (for icons above circles) */
    .marker-icon {
      pointer-events: none;
    }
  </style>

  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>

</head>

<body>

<!-- SIDEBAR MENU -->
<?php include "menu.php"; ?>

<!-- FILTER PANEL -->
<div id="filters" class="card p-3 shadow">
    
 <h5 class="mb-2">Filters</h5>

<label class="form-label mb-1">Disaster Types</label>

<div class="border rounded p-2 mb-2" style="max-height: 220px; overflow-y: auto;">

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="earthquake" id="chk-earthquake">
    <label class="form-check-label" for="chk-earthquake">Earthquakes</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="fire" id="chk-fire">
    <label class="form-check-label" for="chk-fire">Static Fire Zone</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="wildfire" id="chk-wildfire">
    <label class="form-check-label" for="chk-wildfire">Active Wildfires (FIRMS)</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="floods" id="chk-floods">
    <label class="form-check-label" for="chk-floods">Floods & Storms (GDACS)</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="accident" id="chk-accident">
    <label class="form-check-label" for="chk-accident">Accidents</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="explosion" id="chk-explosion">
    <label class="form-check-label" for="chk-explosion">Explosions</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="terror" id="chk-terror">
    <label class="form-check-label" for="chk-terror">Terror Attacks</label>
  </div>

  <div class="form-check mb-1">
    <input class="form-check-input filter-type-checkbox" type="checkbox" value="weather" id="chk-weather">
    <label class="form-check-label" for="chk-weather">Extreme Weather</label>
  </div>
</div>

<div class="form-check mb-2">
  <input class="form-check-input" type="checkbox" id="chk-all">
  <label class="form-check-label fw-bold" for="chk-all">Select All</label>
</div>



  <label class="form-label mt-2">Severity</label>
  <select id="filter-severity" class="form-select">
    <option value="all">All</option>
    <option value="low">Low</option>
    <option value="medium">Medium</option>
    <option value="high">High</option>
  </select>
</div>


<div id="disaster-info-bar" 
     class="shadow-sm"
     style="
        position:absolute;
        top:12px;
        left:280px; 
        right:20px;
        z-index:9999;
        display:flex;
        gap:12px;
        flex-wrap:wrap;
     ">

    <div class="info-card" onclick="openInfoTab('nearby')">
        <h6>Nearby Emergencies</h6>
        <p id="info-nearby">–</p>
    </div>

    <div class="info-card" onclick="openInfoTab('risk')">
        <h6>Risk Level</h6>
        <p id="info-risk">–</p>
    </div>

    <div class="info-card" onclick="openInfoTab('weather')">
        <h6>Weather Alerts</h6>
        <p id="info-weather">–</p>
    </div>

    <div class="info-card" onclick="openInfoTab('wildfires')">
        <h6>Active Wildfires</h6>
        <p id="info-wildfires">–</p>
    </div>

    <div class="info-card" onclick="openInfoTab('terror')">
        <h6>Terror Incidents</h6>
        <p id="info-terror">–</p>
    </div>
    
     <button id="btn-locate"
        style="
            padding:10px 18px;
            background:#6f42c1;
            color:white;
            border:none;
            border-radius:8px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            display:flex;
            align-items:center;
            gap:6px;
            white-space:nowrap;
        ">
        📍 Use My Location
    </button>

</div>

<!-- DETAIL DROPDOWN -->
<div id="disaster-info-details" 
     class="shadow rounded"
     style="
        display:none;
        position:absolute;
        top:90px;
        left:280px;
        right:20px;
        background:white;
        padding:15px;
        z-index:9999;
     ">
    <h5 id="detail-title"></h5>
    <div id="detail-content"></div>
</div>

<!-- MAP CANVAS -->
<div id="map"></div>

<!-- Vuexy Scripts -->
<script src="../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../assets/vendor/libs/popper/popper.js"></script>
<script src="../assets/vendor/js/bootstrap.js"></script>
<script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../assets/vendor/js/menu.js"></script>

<!-- MAPBOX JS -->
<script src='https://api.mapbox.com/mapbox-gl-js/v3.1.2/mapbox-gl.js'></script>

<script>
// --------------------------------------------------
// MAP SETUP
// --------------------------------------------------

mapboxgl.accessToken = <?php echo json_encode(getenv("MAPBOX_ACCESS_TOKEN") ?: "YOUR_MAPBOX_ACCESS_TOKEN"); ?>;

const map = new mapboxgl.Map({
  container: "map",
  style: "mapbox://styles/sebitr/cmiu04p9g002x01qs7fw503qu",
  center: [25.0, 46.0],
  zoom: 5,
});

map.addControl(new mapboxgl.NavigationControl());

// --------------------------------------------------
// API → DB SAVE HELPER
// --------------------------------------------------

function saveDisasterToDB(eventData) {
  return fetch("save_disaster_event.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams(eventData),
  });
}

// --------------------------------------------------
// SMALL PNG MARKER (used for icons above circles)
// now tagged by type so filters can hide/show them
// --------------------------------------------------

function placeSmallIcon(lng, lat, imgPath, size, disasterType) {
  const el = document.createElement("div");
  el.className = "marker-icon";
  el.style.width = size + "px";
  el.style.height = size + "px";
  el.style.backgroundImage = `url(${imgPath})`;
  el.style.backgroundSize = "contain";
  el.style.backgroundRepeat = "no-repeat";
  el.style.backgroundPosition = "center";
  el.style.pointerEvents = "none"; // so circles still clickable

  if (disasterType) {
    el.dataset.type = disasterType; // used by filter
  }

  return new mapboxgl.Marker({ element: el, anchor: "center" })
    .setLngLat([lng, lat])
    .addTo(map);
}

// --------------------------------------------------
// DISASTER LAYER REGISTRY & FILTER FUNCTION
// --------------------------------------------------

// Track all relevant layers by disaster type
const disasterLayers = {
  earthquake: [],
  fire: [],
  wildfire: [],
  floods: [],
  accident: [],
  explosion: [],
  terror: [],
  weather: [],
  all: []
};

function registerLayer(type, layerId) {
  if (disasterLayers[type]) {
    disasterLayers[type].push(layerId);
  }
  disasterLayers.all.push(layerId);
}

document.querySelectorAll(".filter-type-checkbox").forEach(cb => {
  cb.addEventListener("change", applyFilters);
});

document.getElementById("chk-all").addEventListener("change", (e) => {
  const checked = e.target.checked;
  document.querySelectorAll(".filter-type-checkbox").forEach(cb => {
    cb.checked = checked;
  });
  applyFilters();
});


// Main filter function (type-based)
// Hides EVERYTHING that is not related to the selected filter:
//  - mapbox layers
//  - small PNG markers created via placeSmallIcon
function applyFilters() {
  const checkedTypes = [...document.querySelectorAll(".filter-type-checkbox:checked")]
    .map(cb => cb.value);

  const showAll = checkedTypes.length === 0;

  // Hide all layers
  disasterLayers.all.forEach(layerId => {
    if (map.getLayer(layerId)) {
      map.setLayoutProperty(layerId, "visibility", "none");
    }
  });

  document.querySelectorAll(".marker-icon").forEach(el => {
    el.style.display = "none";
  });

  if (showAll) {
    // Show everything
    disasterLayers.all.forEach(layerId => {
      if (map.getLayer(layerId)) {
        map.setLayoutProperty(layerId, "visibility", "visible");
      }
    });
    document.querySelectorAll(".marker-icon").forEach(el => {
      el.style.display = "block";
    });
    return;
  }

  // Show selected types only
  checkedTypes.forEach(type => {
    if (disasterLayers[type]) {
      disasterLayers[type].forEach(layerId => {
        if (map.getLayer(layerId)) {
          map.setLayoutProperty(layerId, "visibility", "visible");
        }
      });
    }

    document.querySelectorAll(`.marker-icon[data-type="${type}"]`)
      .forEach(el => el.style.display = "block");
  });
}


// Attach filter event to the dropdown
document.querySelectorAll(".filter-type-checkbox").forEach(cb => {
  cb.addEventListener("change", applyFilters);
});

function openInfoTab(section) {

  const container = document.getElementById("disaster-info-details");
  const title = document.getElementById("detail-title");
  const content = document.getElementById("detail-content");

  if (!container || !title || !content) return;

  // Set the title dynamically
  const titles = {
    nearby: "Nearby Emergencies",
    risk: "Risk Level Details",
    weather: "Weather Alerts",
    wildfires: "Active Wildfires",
    terror: "Terror Incidents"
  };

  title.innerText = titles[section] || "Details";

  // Fill content — you can later replace this with real data
  content.innerHTML = `
      <p>This panel will show detailed information for: <strong>${section}</strong>.</p>
      <p>Implement dynamic content here based on your analytics.</p>
  `;

  // Show panel
  container.style.display = "block";
}


// --------------------------------------------------
// 1) EARTHQUAKE API (USGS)
// --------------------------------------------------

async function loadEarthquakes() {
  const response = await fetch(
    "https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/all_day.geojson"
  );
  const data = await response.json();

  // Insert each earthquake into DB and add small PNG icon
  data.features.forEach((f) => {
    const props = f.properties;
    const lng = f.geometry.coordinates[0];
    const lat = f.geometry.coordinates[1];

    // Save to DB
    saveDisasterToDB({
      type: "earthquake",
      title: props.place,
      description: "Magnitude " + props.mag,
      severity: props.mag >= 5 ? 3 : props.mag >= 3 ? 2 : 1,
      lat: lat,
      lng: lng,
      external_id: props.ids || props.code,
      raw_payload: JSON.stringify(props),
      start_time: new Date(props.time).toISOString().slice(0, 19).replace("T", " "),
    });

    // 🔹 Small EARTHQUAKE PNG ICON, smaller than circle
    placeSmallIcon(lng, lat, "../assets/icons/earthquake.png", 10, "earthquake");
  });

  map.addSource("earthquakes", {
    type: "geojson",
    data,
  });

  map.addLayer({
    id: "earthquake-points",
    type: "circle",
    source: "earthquakes",
    paint: {
      "circle-radius": [
        "interpolate",
        ["linear"],
        ["zoom"],
        0,
        ["interpolate", ["linear"], ["to-number", ["get", "mag"]], 0, 6, 3, 12, 5, 20],
        24,
        ["interpolate", ["linear"], ["to-number", ["get", "mag"]], 0, 6, 3, 12, 5, 20],
      ],
      "circle-color": [
        "interpolate",
        ["linear"],
        ["to-number", ["get", "mag"]],
        0,
        "#ffff00",
        3,
        "#ff9900",
        5,
        "#ff0000",
      ],
      "circle-opacity": 0.85,
    },
  });

  // register for filters
  registerLayer("earthquake", "earthquake-points");

  map.on("click", "earthquake-points", (e) => {
    const p = e.features[0].properties;
    new mapboxgl.Popup()
      .setLngLat(e.lngLat)
      .setHTML(`
          <h4>${p.place}</h4>
          <p><strong>Magnitude:</strong> ${p.mag}</p>
          <p><strong>Time:</strong> ${new Date(p.time)}</p>
      `)
      .addTo(map);
  });

  // apply filters in case user changed filter before data loaded
  applyFilters();
}

// --------------------------------------------------
// 3) USER LOCATION ANALYTICS
// --------------------------------------------------

document.getElementById("btn-locate").addEventListener("click", () => {
  if (!navigator.geolocation) return alert("Geolocation not supported.");

  navigator.geolocation.getCurrentPosition(
    (pos) => {
      const userLng = pos.coords.longitude;
      const userLat = pos.coords.latitude;

      map.flyTo({
    center: [userLng, userLat],
    zoom: 16.5,         // closer to the ground
    pitch: 75,          // tilt camera (0–85)
    bearing: 20,        // slight rotation for dynamic angle
    speed: 1.2,         // animation speed
    curve: 1.6,         // smoother arc
    essential: true
});


      if (!map.getSource("user-location")) {
        map.addSource("user-location", {
          type: "geojson",
          data: {
            type: "Feature",
            geometry: { type: "Point", coordinates: [userLng, userLat] },
          },
        });

        map.addLayer({
          id: "user-location-layer",
          type: "circle",
          source: "user-location",
          paint: {
            "circle-radius": 10,
            "circle-color": "#007bff",
            "circle-stroke-width": 2,
            "circle-stroke-color": "#ffffff",
          },
        });
      } else {
        map.getSource("user-location").setData({
          type: "Feature",
          geometry: { type: "Point", coordinates: [userLng, userLat] },
        });
      }

      calculateUserAnalytics(userLat, userLng);
    },
    () => alert("Location permission denied.")
  );
});

function calculateUserAnalytics(lat, lng) {
  const userPoint = turf.point([lng, lat]);
  const radiusKm = 50;
  let counts = { nearby: 0, weather: 0, wildfires: 0, terror: 0 };

  const layers = [
    "earthquake-points",
    "firms-wildfires-layer",
    "gdacs-events-layer",
    "terror-events-layer",
    "explosions-layer",
    "traffic-accidents-layer",
    "extreme-weather-layer",
  ];

  layers.forEach((layerId) => {
    const layer = map.getLayer(layerId);
    if (!layer) return;
    const src = map.getSource(layer.source);
    if (!src || !src._data || !src._data.features) return;

    src._data.features.forEach((f) => {
      const dist = turf.distance(userPoint, f, { units: "kilometers" });
      if (dist <= radiusKm) {
        counts.nearby++;
        if (layerId === "firms-wildfires-layer") counts.wildfires++;
        if (layerId === "terror-events-layer") counts.terror++;
        if (layerId === "extreme-weather-layer") counts.weather++;
      }
    });
  });

  document.getElementById("info-nearby").innerText = counts.nearby;
  document.getElementById("info-wildfires").innerText = counts.wildfires;
  document.getElementById("info-terror").innerText = counts.terror;
  document.getElementById("info-weather").innerText = counts.weather;

  const riskScore = counts.nearby > 20 ? "High" : counts.nearby > 10 ? "Medium" : "Low";
  document.getElementById("info-risk").innerText = riskScore;
}

// --------------------------------------------------
// 4) WILDFIRES (NASA FIRMS)
// --------------------------------------------------

async function loadFirmsWildfires() {
  const url =
    "https://firms.modaps.eosdis.nasa.gov/data/active_fire/modis-c6.1/csv/MODIS_C6_1_Global_7d.csv";

  const res = await fetch(url);
  const text = await res.text();

  const rows = text.trim().split("\n");
  const header = rows.shift().split(",");

  const latIdx = header.indexOf("latitude");
  const lonIdx = header.indexOf("longitude");
  const brightIdx = header.indexOf("brightness");
  const confIdx = header.indexOf("confidence");
  const dateIdx = header.indexOf("acq_date");
  const timeIdx = header.indexOf("acq_time");

  const features = rows.map((line) => {
    const cols = line.split(",");
    const lat = parseFloat(cols[latIdx]);
    const lon = parseFloat(cols[lonIdx]);
    const brightness = parseFloat(cols[brightIdx]);
    const conf = parseFloat(cols[confIdx]);
    const date = cols[dateIdx];
    const time = cols[timeIdx];

    // SAVE TO DB
    saveDisasterToDB({
      type: "wildfire",
      title: "NASA FIRMS Wildfire",
      description: `Brightness ${brightness}, Confidence ${conf}%`,
      severity: conf >= 80 ? 3 : conf >= 50 ? 2 : 1,
      lat,
      lng: lon,
      external_id: `${lat}-${lon}-${date}-${time}`,
      raw_payload: JSON.stringify({ lat, lon, brightness, conf, date, time }),
      start_time: `${date} ${time.slice(0, 2)}:${time.slice(2, 4)}:00`,
    });

    // 🔥 small FIRE icon, smaller than circle
    placeSmallIcon(lon, lat, "../assets/icons/fire.png", 10, "wildfire");

    return {
      type: "Feature",
      geometry: { type: "Point", coordinates: [lon, lat] },
      properties: {
        type: "wildfire",
        brightness,
        confidence: conf,
        datetime: `${date} ${time}`,
        severity: conf >= 80 ? "high" : conf >= 50 ? "medium" : "low",
      },
    };
  });

  const geojson = { type: "FeatureCollection", features };

  map.addSource("firms-wildfires", { type: "geojson", data: geojson });

  map.addLayer({
    id: "firms-wildfires-layer",
    type: "circle",
    source: "firms-wildfires",
    paint: {
      "circle-color": [
        "match",
        ["get", "severity"],
        "high",
        "#ff0000",
        "medium",
        "#ff9900",
        "low",
        "#ffff00",
        "#ffcc00",
      ],
      "circle-radius": 6,
      "circle-opacity": 0.85,
      "circle-stroke-width": 1,
      "circle-stroke-color": "#660000",
    },
  });

  registerLayer("wildfire", "firms-wildfires-layer");
  applyFilters();
}

// --------------------------------------------------
// 5) FLOODS & STORMS (GDACS)
// --------------------------------------------------

async function loadGdacsEvents() {
  const toDate = new Date();
  const fromDate = new Date();
  fromDate.setDate(toDate.getDate() - 30);

  const toStr = toDate.toISOString().slice(0, 10);
  const fromStr = fromDate.toISOString().slice(0, 10);

  const url =
    "https://www.gdacs.org/gdacsapi/api/events/geteventlist/SEARCH?" +
    `eventlist=FL;TC&fromdate=${fromStr}&todate=${toStr}&alertlevel=orange;red`;

  const res = await fetch(url);
  const data = await res.json();

  const features = [];

  (data?.events || []).forEach((ev) => {
    saveDisasterToDB({
      type: ev.eventtype.toLowerCase(),
      title: ev.title || ev.eventname,
      description: `Alert ${ev.alertlevel}, Severity ${ev.severity}`,
      severity: ev.alertlevel === "Red" ? 3 : ev.alertlevel === "Orange" ? 2 : 1,
      lat: ev.latitude,
      lng: ev.longitude,
      external_id: ev.eventid,
      raw_payload: JSON.stringify(ev),
      start_time: ev.fromdate,
    });

    features.push({
      type: "Feature",
      geometry: ev.geometry || {
        type: "Point",
        coordinates: [ev.longitude, ev.latitude],
      },
      properties: {
        name: ev.title,
        hazard: ev.eventtype,
        alertlevel: ev.alertlevel,
        severity: ev.severity,
        fromDate: ev.fromdate,
        toDate: ev.todate,
      },
    });

    // 🌊 Optional: small flood icon above circle
    placeSmallIcon(ev.longitude, ev.latitude, "../assets/icons/flood.png", 18, "floods");
  });

  map.addSource("gdacs-events", {
    type: "geojson",
    data: { type: "FeatureCollection", features },
  });

  map.addLayer({
    id: "gdacs-events-layer",
    type: "circle",
    source: "gdacs-events",
    paint: {
      "circle-color": [
        "match",
        ["get", "alertlevel"],
        "Red",
        "#ff0000",
        "Orange",
        "#ff9900",
        "Green",
        "#00cc66",
        "#3366ff",
      ],
      "circle-radius": 8,
    },
  });

  registerLayer("floods", "gdacs-events-layer");
  applyFilters();
}

// --------------------------------------------------
// 6) TRAFFIC ACCIDENTS (HERE API)
// --------------------------------------------------

async function loadTrafficAccidents() {
  const hereTrafficApiKey = <?php echo json_encode(getenv("HERE_TRAFFIC_API_KEY") ?: ""); ?>;
  if (!hereTrafficApiKey) {
    console.warn("HERE traffic API key is not configured.");
    return;
  }

  const url =
    `https://traffic.ls.hereapi.com/traffic/6.3/incidents.json?apiKey=${encodeURIComponent(hereTrafficApiKey)}&bbox=43,20;49,30`;

  const res = await fetch(url);
  const data = await res.json();

  const features = [];

  data?.TRAFFICITEMS?.TRAFFICITEM?.forEach((item) => {
    const coord = item.LOCATION?.GEOLOC?.ORIGIN?.DISPLAYPOINT;
    if (!coord) return;

    features.push({
      type: "Feature",
      geometry: {
        type: "Point",
        coordinates: [coord.LONGITUDE, coord.LATITUDE],
      },
      properties: {
        type: "accident",
        description: item.TRAFFICITEMDESCRIPTION[0].content,
        severity: item.CRITICALITY?.DESCRIPTION || "low",
      },
    });
  });

  const geo = { type: "FeatureCollection", features };

  map.addSource("traffic-accidents", { type: "geojson", data: geo });

  map.addLayer({
    id: "traffic-accidents-layer",
    type: "symbol",
    source: "traffic-accidents",
    layout: {
      "icon-image": "accident-icon",
      "icon-size": 0.12,
      "icon-allow-overlap": true,
    },
  });

  registerLayer("accident", "traffic-accidents-layer");
  applyFilters();
}

// --------------------------------------------------
// 7) EXPLOSIONS (GDELT)
// --------------------------------------------------

async function loadExplosions() {
  const url =
    "https://api.gdeltproject.org/api/v2/geo/geo?query=explosion&timespan=24h&format=geojson";
  const res = await fetch(url);
  const geojson = await res.json();

  map.addSource("explosions", { type: "geojson", data: geojson });

  map.addLayer({
    id: "explosions-layer",
    type: "symbol",
    source: "explosions",
    layout: {
      "icon-image": "explosion-icon",
      "icon-size": 0.12,
      "icon-allow-overlap": true,
    },
  });

  registerLayer("explosion", "explosions-layer");
  applyFilters();
}

// --------------------------------------------------
// 8) HARDCODED TERROR
// --------------------------------------------------

function loadTerrorEvents() {
  const terrorGeojson = {
    type: "FeatureCollection",
    features: [
      {
        type: "Feature",
        geometry: { type: "Point", coordinates: [26.1025, 44.4268] },
        properties: {
          type: "terror",
          title: "Armed Attack in Bucharest",
          description: "Simulated armed attack in central area.",
          severity: "high",
        },
      },
      {
        type: "Feature",
        geometry: { type: "Point", coordinates: [23.5944, 46.7712] },
        properties: {
          type: "terror",
          title: "Suspicious Device in Cluj",
          description: "Simulated bomb threat near transport hub.",
          severity: "medium",
        },
      },
      {
        type: "Feature",
        geometry: { type: "Point", coordinates: [21.2292, 45.7494] },
        properties: {
          type: "terror",
          title: "Security Incident in Timișoara",
          description: "Simulated small-scale violent incident.",
          severity: "low",
        },
      },
    ],
  };

  // SAVE TO DB
  terrorGeojson.features.forEach((f) => {
    const p = f.properties;

    saveDisasterToDB({
      type: "terror",
      title: p.title,
      description: p.description,
      severity: p.severity === "high" ? 3 : p.severity === "medium" ? 2 : 1,
      lat: f.geometry.coordinates[1],
      lng: f.geometry.coordinates[0],
      external_id: `${p.title}-${f.geometry.coordinates.join(",")}`,
      raw_payload: JSON.stringify(p),
    });
  });

  map.addSource("terror-events", {
    type: "geojson",
    data: terrorGeojson,
  });

  map.addLayer({
    id: "terror-events-layer",
    type: "symbol",
    source: "terror-events",
    layout: {
      "icon-image": "terror-icon",
      "icon-size": 0.12,
      "icon-allow-overlap": true,
    },
  });

  registerLayer("terror", "terror-events-layer");
  applyFilters();
}

// --------------------------------------------------
// 9) HARDCODED EXTREME WEATHER
// --------------------------------------------------

function loadExtremeWeather() {
  const weatherGeojson = {
    type: "FeatureCollection",
    features: [
      {
        type: "Feature",
        geometry: { type: "Point", coordinates: [27.6014, 47.1585] },
        properties: {
          type: "weather",
          title: "Severe Thunderstorm",
          description: "Heavy rain, lightning and strong winds.",
          severity: "high",
        },
      },
      {
        type: "Feature",
        geometry: { type: "Point", coordinates: [24.9668, 45.9432] },
        properties: {
          type: "weather",
          title: "Heavy Snow & Ice",
          description: "Low visibility and dangerous road conditions.",
          severity: "medium",
        },
      },
      {
        type: "Feature",
        geometry: { type: "Point", coordinates: [28.6348, 44.1733] },
        properties: {
          type: "weather",
          title: "Dense Fog",
          description: "Reduced visibility along coastal roads.",
          severity: "low",
        },
      },
    ],
  };

  // SAVE WEATHER EVENTS TO DB
  weatherGeojson.features.forEach((f) => {
    const p = f.properties;

    saveDisasterToDB({
      type: "weather",
      title: p.title,
      description: p.description,
      severity: p.severity === "high" ? 3 : p.severity === "medium" ? 2 : 1,
      lat: f.geometry.coordinates[1],
      lng: f.geometry.coordinates[0],
      external_id: p.title + f.geometry.coordinates.join(","),
      raw_payload: JSON.stringify(p),
    });
  });

  map.addSource("extreme-weather", {
    type: "geojson",
    data: weatherGeojson,
  });

  map.addLayer({
    id: "extreme-weather-layer",
    type: "symbol",
    source: "extreme-weather",
    layout: {
      "icon-image": "weather-icon",
      "icon-size": 0.12,
      "icon-allow-overlap": true,
    },
  });

  registerLayer("weather", "extreme-weather-layer");
  applyFilters();
}

// --------------------------------------------------
// 10) HARDCODED CLUJ DISASTERS
// --------------------------------------------------

function loadHardcodedClujDisasters() {
  const disasters = [
    {
      type: "earthquake",
      title: "Small Earthquake Near Cluj",
      description: "Minor seismic activity detected near Florești.",
      severity: 1,
      lat: 46.746,
      lng: 23.508,
      external_id: "hardcoded-eq-1",
    },
    {
      type: "wildfire",
      title: "Forest Fire – Făget",
      description: "Local vegetation fire reported in Făget forest.",
      severity: 2,
      lat: 46.722,
      lng: 23.518,
      external_id: "hardcoded-fire-1",
    },
    {
      type: "weather",
      title: "Severe Windstorm Warning",
      description: "Strong winds and possible falling debris.",
      severity: 2,
      lat: 46.77,
      lng: 23.6,
      external_id: "hardcoded-weather-1",
    },
    {
      type: "flood",
      title: "Someșul Mic Flood Zone",
      description: "River overflow risk due to rainfall.",
      severity: 3,
      lat: 46.78,
      lng: 23.56,
      external_id: "hardcoded-flood-1",
    },
    {
      type: "accident",
      title: "Traffic Accident – Zorilor",
      description: "Two-car collision reported.",
      severity: 1,
      lat: 46.753,
      lng: 23.585,
      external_id: "hardcoded-accident-1",
    },
    {
      type: "explosion",
      title: "Industrial Explosion – Apahida",
      description: "Explosion reported at a storage facility.",
      severity: 3,
      lat: 46.825,
      lng: 23.75,
      external_id: "hardcoded-explosion-1",
    },
    {
      type: "terror",
      title: "Simulated Terror Scenario – Cluj Arena",
      description: "Suspicious package training exercise.",
      severity: 2,
      lat: 46.77,
      lng: 23.563,
      external_id: "hardcoded-terror-1",
    },
  ];

  disasters.forEach((ev) => {
    // Save to DB
    saveDisasterToDB(ev);

    const geo = {
      type: "FeatureCollection",
      features: [
        {
          type: "Feature",
          geometry: { type: "Point", coordinates: [ev.lng, ev.lat] },
          properties: ev,
        },
      ],
    };

    const sourceId = "hardcoded-" + ev.external_id;
    const layerId = sourceId + "-layer";

    map.addSource(sourceId, { type: "geojson", data: geo });

    if (ev.type === "earthquake") {
      map.addLayer({
        id: layerId,
        type: "circle",
        source: sourceId,
        paint: {
          "circle-radius": ev.severity * 6 + 6,
          "circle-color":
            ev.severity === 3 ? "#ff0000" : ev.severity === 2 ? "#ff9900" : "#ffff00",
        },
      });

      placeSmallIcon(ev.lng, ev.lat, "../assets/icons/earthquake.png", 10, "earthquake");

    } else if (ev.type === "wildfire") {
      map.addLayer({
        id: layerId,
        type: "circle",
        source: sourceId,
        paint: {
          "circle-radius": 6,
          "circle-opacity": 0.85,
          "circle-color":
            ev.severity === 3 ? "#ff0000" : ev.severity === 2 ? "#ff9900" : "#ffff00",
          "circle-stroke-width": 1,
          "circle-stroke-color": "#660000",
        },
      });

      placeSmallIcon(ev.lng, ev.lat, "../assets/icons/fire.png", 10, "wildfire");

    } else if (ev.type === "weather") {
      map.addLayer({
        id: layerId,
        type: "symbol",
        source: sourceId,
        layout: { "icon-image": "weather-icon", "icon-size": 0.12, "icon-allow-overlap": true },
      });

    } else if (ev.type === "flood") {
      map.addLayer({
        id: layerId,
        type: "circle",
        source: sourceId,
        paint: {
          "circle-radius": 12,
          "circle-color": "rgba(0, 120, 255, 0.5)",
          "circle-stroke-color": "#0040ff",
          "circle-stroke-width": 2,
        },
      });
      placeSmallIcon(ev.lng, ev.lat, "../assets/icons/flood.png", 18, "floods");

    } else if (ev.type === "accident") {
      map.addLayer({
        id: layerId,
        type: "symbol",
        source: sourceId,
        layout: { "icon-image": "accident-icon", "icon-size": 0.12, "icon-allow-overlap": true },
      });

    } else if (ev.type === "explosion") {
      map.addLayer({
        id: layerId,
        type: "symbol",
        source: sourceId,
        layout: { "icon-image": "explosion-icon", "icon-size": 0.12, "icon-allow-overlap": true },
      });

    } else if (ev.type === "terror") {
      map.addLayer({
        id: layerId,
        type: "symbol",
        source: sourceId,
        layout: { "icon-image": "terror-icon", "icon-size": 0.12, "icon-allow-overlap": true },
      });
    }

    // register this hardcoded layer under the proper type key
    const typeKey = ev.type === "flood" ? "floods" : ev.type;
    if (disasterLayers[typeKey]) {
      registerLayer(typeKey, layerId);
    }

    map.on("click", layerId, (e) => {
      const p = e.features[0].properties;
            new mapboxgl.Popup()
      .setLngLat(e.lngLat)
      .setHTML(`
          <div class="popup-title">${p.title || p.place}</div>
          <div class="popup-subtitle">${p.type || "Disaster Event"}</div>
    
          <p class="popup-text">${p.description || ""}</p>
    
          <p class="popup-text"><span class="popup-label">Severity:</span> 
             <span class="popup-badge ${p.severity == 3 ? "high" : p.severity == 2 ? "medium" : "low"}">
             ${p.severity}
             </span>
          </p>
    
          <p class="popup-text"><span class="popup-label">Type:</span> ${p.type}</p>
      `)
      .addTo(map);
    });

    map.on("mouseenter", layerId, () => {
      map.getCanvas().style.cursor = "pointer";
    });
    map.on("mouseleave", layerId, () => {
      map.getCanvas().style.cursor = "";
    });
  });

  applyFilters();
}

// --------------------------------------------------
// 11) ICON LOADING & ALL LOADERS + DEMO FIRE POLYGON
// --------------------------------------------------

function getFilterTypeKey(dbType) {
    switch (dbType) {
        case "flood": return "floods";
        case "extreme_weather": return "weather";
        case "earthquake": return "earthquake";
        case "fire": return "fire";
        case "terror_attack": return "terror";
        case "major_road_accident":
        case "accident_explosion":
            return "accident";
        default:
            return "other";
    }
}


// ICON MAP FOR DATABASE DISASTERS
const dbIcons = {
    earthquake: "../assets/icons/earthquake.png",
    flood: "../assets/icons/flood.png",
    extreme_weather: "../assets/icons/bad_weather.png",
    fire: "../assets/icons/fire.png",
    major_road_accident: "../assets/icons/accident.png",
    accident_explosion: "../assets/icons/accident.png",
    terror_attack: "../assets/icons/terrorist.png",
    public_health: "../assets/icons/bad_weather.png",
    other: "../assets/icons/accident.png"
};


async function loadDatabaseDisasters() {
    const res = await fetch("get_disasters.php");
    const geojson = await res.json();

    // ---- ICON MARKERS ABOVE CIRCLES ----
    geojson.features.forEach(f => {
        const t = f.properties.type;
        const icon = dbIcons[t] || "../assets/icons/accident.png";

        placeSmallIcon(
            f.geometry.coordinates[0], 
            f.geometry.coordinates[1], 
            icon,
            14,   // small icon size
            getFilterTypeKey(t) // map DB type to filter group
        );
    });

    // ---- ADD SOURCE ----
    map.addSource("db-disasters", {
        type: "geojson",
        data: geojson
    });

    // ---- ADD LAYER ----
    map.addLayer({
        id: "db-disasters-layer",
        type: "circle",
        source: "db-disasters",
        paint: {
            "circle-radius": [
                "interpolate", ["linear"], ["get", "severity_level"],
                1, 6,
                2, 10,
                3, 14
            ],
            "circle-color": [
                "match",
                ["get", "type"],
                "flood", "#0077ff",
                "extreme_weather", "#ffaa00",
                "fire", "#ff3333",
                "earthquake", "#9900ff",
                "terror_attack", "#000000",
                "accident_explosion", "#cc0000",
                "#888888"
            ],
            "circle-opacity": 0.85,
            "circle-stroke-width": 2,
            "circle-stroke-color": "#333"
        }
    });

    // ---- REGISTER FOR FILTERS ----
    geojson.features.forEach(f => {
        const typeKey = getFilterTypeKey(f.properties.type);
        if (disasterLayers[typeKey]) {
            disasterLayers[typeKey].push("db-disasters-layer");
        }
    });

    // ---- POPUP ----
    map.on("click", "db-disasters-layer", (e) => {
        const p = e.features[0].properties;

        new mapboxgl.Popup()
            .setLngLat(e.lngLat)
            .setHTML(`
                <div class="popup-title">${p.title}</div>
                <div class="popup-subtitle">${p.type}</div>

                <p class="popup-text">${p.description}</p>

                <p class="popup-text">
                    <span class="popup-label">Severity:</span>
                    <span class="popup-badge ${p.severity_level == 3 ? "high" : p.severity_level == 2 ? "medium" : "low"}">
                        ${p.severity_level}
                    </span>
                </p>
            `)
            .addTo(map);
    });

    applyFilters();
}


map.on("load", () => {
  // DEMO FIRE POLYGON
  map.addSource("fire-zone", {
    type: "geojson",
    data: {
      type: "Feature",
      geometry: {
        type: "Polygon",
        coordinates: [
          [
            [24.8, 45.5],
            [25.0, 45.5],
            [25.0, 45.7],
            [24.8, 45.7],
            [24.8, 45.5],
          ],
        ],
      },
      properties: {
        type: "fire",
        severity: "high",
        title: "Wildfire Zone",
        description: "Active wildfire detected in this area.",
      },
    },
  });

  map.addLayer({
    id: "fire-zone-layer",
    type: "fill",
    source: "fire-zone",
    paint: {
      "fill-color": "rgba(255, 0, 0, 0.35)",
      "fill-outline-color": "rgba(255, 0, 0, 0.95)",
    },
  });

  registerLayer("fire", "fire-zone-layer");

  map.on("click", "fire-zone-layer", (e) => {
    const p = e.features[0].properties;
    new mapboxgl.Popup()
      .setLngLat(e.lngLat)
      .setHTML(`
        <h4>${p.title}</h4>
        <p>${p.description}</p>
        <strong>Severity:</strong> ${p.severity}
      `)
      .addTo(map);
  });

  map.on("mouseenter", "fire-zone-layer", () => {
    map.getCanvas().style.cursor = "pointer";
  });
  map.on("mouseleave", "fire-zone-layer", () => {
    map.getCanvas().style.cursor = "";
  });

  // LOAD PNG ICONS FOR SYMBOL LAYERS
  map.loadImage("../assets/icons/accident.png", (error, image) => {
    if (!error && !map.hasImage("accident-icon")) {
      map.addImage("accident-icon", image);
    }
  });

  map.loadImage("../assets/icons/terrorist.png", (error, image) => {
    if (!error && !map.hasImage("terror-icon")) {
      map.addImage("terror-icon", image);
    }
  });

  map.loadImage("../assets/icons/bad_weather.png", (error, image) => {
    if (!error && !map.hasImage("weather-icon")) {
      map.addImage("weather-icon", image);
    }
  });

  map.loadImage("../assets/icons/earthquake.png", (error, image) => {
    if (!error && !map.hasImage("earthquake-icon")) {
      map.addImage("earthquake-icon", image);
    }
  });

  map.loadImage("../assets/icons/fire.png", (error, image) => {
    if (!error && !map.hasImage("fire-icon")) {
      map.addImage("fire-icon", image);
    }
  });

  map.loadImage("../assets/icons/flood.png", (error, image) => {
    if (!error && !map.hasImage("flood-icon")) {
      map.addImage("flood-icon", image);
    }
  });

  // Call all data loaders
  loadEarthquakes();
  loadFirmsWildfires();
  loadGdacsEvents();
  loadTrafficAccidents();
  loadExplosions();
  loadTerrorEvents();
  loadExtremeWeather();
  loadHardcodedClujDisasters();
  loadDatabaseDisasters();

  // Ensure initial state matches current dropdown (probably "all")
  applyFilters();
});
</script>

</body>
</html>
