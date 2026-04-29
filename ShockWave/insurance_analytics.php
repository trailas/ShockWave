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
        content="width=device-width, initial-scale=1.0, minimum-scale=1.0" />

  <title>ShockWave</title>

  <!-- Vuexy Core CSS -->
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

  <!-- MAPBOX -->
  <link href="https://api.mapbox.com/mapbox-gl-js/v3.1.2/mapbox-gl.css" rel="stylesheet" />

  <style>
    body { overflow: hidden; }

    #map {
      position: absolute;
      top: 0;
      right: 0;
      width: calc(100% - 260px); /* minus sidebar */
      height: 100vh;
    }

    #filters {
      position: absolute;
      top: 20px;
      right: 25px;
      width: 320px;
      z-index: 9999;
    }

    #report-box {
      position: absolute;
      bottom: 0;
      left: 260px;
      right: 0;
      height: 280px;
      background: #fff;
      border-top: 1px solid #ddd;
      box-shadow: 0 -4px 14px rgba(0,0,0,0.06);
      padding: 18px 22px;
      overflow-y: auto;
      display: none;
      z-index: 9000;
    }
    /* --- ShockWave Panel Styling --- */
    #filters {
        border-radius: 16px;
        padding: 22px !important;
        background: #ffffff;
        box-shadow: 0 6px 22px rgba(0,0,0,0.10);
        border: 1px solid #eee;
    }
    
    /* Panel title */
    #filters h5 {
        font-size: 20px;
        font-weight: 700;
        color: #2a2a2a;
    }
    
    /* Small description */
    #filters p {
        font-size: 13px;
        color: #7c7c7c;
    }
    
    /* Section labels */
    #filters .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #444;
    }
    
    /* Select fields */
    #filters .form-select {
        border-radius: 10px;
        padding: 10px 12px;
        border: 1px solid #d6d6d6;
        font-size: 14px;
        transition: 0.2s;
    }
    
    #filters .form-select:focus {
        border-color: #6A5DF6;
        box-shadow: 0 0 6px rgba(106, 93, 246, 0.3);
    }
    
    /* Switch */
    #filters .form-check-input:checked {
        background-color: #6A5DF6 !important;
        border-color: #6A5DF6 !important;
    }
    
    /* Primary Button */
    #generate-report {
        background: #6A5DF6 !important;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        box-shadow: 0 4px 14px rgba(106, 93, 246, 0.35);
        transition: 0.2s;
    }
    
    #generate-report:hover {
        background: #594be4 !important;
        transform: translateY(-1px);
    }
    
    /* --- Risk Report Styling --- */
    #risk-summary {
        border-radius: 16px;
        padding: 20px !important;
        background: #ffffff;
        border: 1px solid #eee;
        box-shadow: 0 6px 22px rgba(0,0,0,0.12);
    }
    
    #risk-summary h5 {
        font-size: 19px;
        font-weight: 700;
        color: #2a2a2a;
    }
    
    /* Risk report text */
       #risk-summary {
        position: absolute;
        top: 20px;          /* distance from top */
        left: 260px;        /* next to sidebar */
        width: 320px;       /* same width as filters */
        z-index: 9999;
    
        border-radius: 16px;
        padding: 20px !important;
        background: #ffffff;
        border: 1px solid #eee;
        box-shadow: 0 6px 22px rgba(0,0,0,0.12);
    }

    #risk-summary {
    top: calc(20px + 420px);  /* 420px = height of filters panel */
    }

    /* --- Risk Report Panel --- */
    #risk-summary {
        position: absolute;
        top: 20px;            /* distance from the top */
        left: 300px;          /* space from menu (260px menu + 40px gap) */
        width: 320px;
    
        border-radius: 16px;
        padding: 20px !important;
        background: #ffffff;
        border: 1px solid #eee;
        box-shadow: 0 6px 22px rgba(0,0,0,0.12);
        z-index: 9999;
        display: none;
    }

    
    /* List bullets with purple accent */
    #risk-summary-content ul li::marker {
        color: #6A5DF6;
    }
    
    /* Divider */
    #filters hr {
        border-top: 1px solid #e3e3e3;
        margin: 12px 0;
    }

  </style>

  <script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>
</head>

<body>

<?php include "menu.php"; ?>

<!-- FILTER PANEL -->
<div id="filters" class="card shadow p-3">
  <h5 class="mb-2">Insurance Analytics</h5>
  <p class="text-muted mb-2" style="font-size: 12px;">
    Select a country, region and city, or click on the map and use a radius to analyze risk.
  </p>

  <!-- COUNTRY -->
  <label class="form-label mt-1">Country</label>
  <select id="country" class="form-select">
    <option value="">Choose...</option>
    <option value="RO">Romania</option>
    <option value="DE">Germany</option>
  </select>

  <!-- REGION -->
  <label class="form-label mt-2">Region</label>
  <select id="region" class="form-select" disabled>
    <option value="">Choose...</option>
  </select>

  <!-- CITY -->
  <label class="form-label mt-2">City</label>
  <select id="city" class="form-select" disabled>
    <option value="">Choose...</option>
  </select>

  <hr class="my-3">

  <!-- RADIUS -->
  <div class="form-check form-switch mb-1">
    <input class="form-check-input" type="checkbox" id="use-radius">
    <label class="form-check-label" for="use-radius">
      Use radius selection on map
    </label>
  </div>
  <small class="text-muted d-block mb-2" style="font-size: 11px;">
    When enabled, click on the map to choose center. A circle will show the selected area.
  </small>

  <label class="form-label">Radius</label>
  <select id="radius" class="form-select">
    <option value="0.5">0.5 km</option>
    <option value="1">1 km</option>
    <option value="2">2 km</option>
    <option value="10">10 km</option>
    <option value="20">20 km</option>
  </select>

  <button id="generate-report" class="btn btn-primary w-100 mt-3">
    Generate Report
  </button>
</div>

<div id="risk-summary" class="card shadow p-3">
  <h5 class="mb-2">Risk Report</h5>
  <div id="risk-summary-content" style="font-size:14px;"></div>
</div>



<!-- MAP -->
<div id="map"></div>


<!-- JS -->
<script src="https://api.mapbox.com/mapbox-gl-js/v3.1.2/mapbox-gl.js"></script>
<script>
// ---------------------------------------------------------------------
// 1. MAP INITIALIZATION
// ---------------------------------------------------------------------

mapboxgl.accessToken = <?php echo json_encode(getenv("MAPBOX_ACCESS_TOKEN") ?: "YOUR_MAPBOX_ACCESS_TOKEN"); ?>;

const map = new mapboxgl.Map({
  container: "map",
  style: "mapbox://styles/sebitr/cmiu04p9g002x01qs7fw503qu",
  center: [25.0, 46.0],
  zoom: 5
});

map.addControl(new mapboxgl.NavigationControl());

// ---------------------------------------------------------------------
// 2. COUNTRY → REGION → CITY DATA (ROMANIA + GERMANY)
// ---------------------------------------------------------------------

// For simplicity, regions have a list of cities with coordinates.
// You can expand this list as needed.
const geoHierarchy = {
  RO: {
    name: "Romania",
    regions: {
      "Transylvania": [
        { name: "Cluj-Napoca", lng: 23.5944, lat: 46.7712 },
        { name: "Brașov", lng: 25.6012, lat: 45.6580 }
      ],
      "Muntenia": [
        { name: "București", lng: 26.1025, lat: 44.4268 },
        { name: "Ploiești", lng: 26.0129, lat: 44.94 }
      ],
      "Moldova": [
        { name: "Iași", lng: 27.6014, lat: 47.1585 }
      ],
      "Banat": [
        { name: "Timișoara", lng: 21.2292, lat: 45.7494 }
      ],
      "Dobrogea": [
        { name: "Constanța", lng: 28.6348, lat: 44.1733 }
      ]
    }
  },
  DE: {
    name: "Germany",
    regions: {
      "Bavaria": [
        { name: "Munich", lng: 11.5820, lat: 48.1351 },
        { name: "Nuremberg", lng: 11.0767, lat: 49.4521 }
      ],
      "Berlin": [
        { name: "Berlin", lng: 13.4050, lat: 52.52 }
      ],
      "North Rhine-Westphalia": [
        { name: "Cologne", lng: 6.9603, lat: 50.9375 },
        { name: "Düsseldorf", lng: 6.7735, lat: 51.2277 }
      ],
      "Hesse": [
        { name: "Frankfurt am Main", lng: 8.6821, lat: 50.1109 }
      ]
    }
  }
};

const countrySelect = document.getElementById("country");
const regionSelect  = document.getElementById("region");
const citySelect    = document.getElementById("city");
const radiusSelect  = document.getElementById("radius");
const useRadiusChk  = document.getElementById("use-radius");

// ---------------------------------------------------------------------
// 3. POPULATE REGIONS WHEN COUNTRY CHANGES
// ---------------------------------------------------------------------

countrySelect.addEventListener("change", () => {
  const countryCode = countrySelect.value;
  regionSelect.innerHTML = '<option value="">Choose...</option>';
  citySelect.innerHTML = '<option value="">Choose...</option>';
  regionSelect.disabled = true;
  citySelect.disabled = true;

  if (!countryCode || !geoHierarchy[countryCode]) {
    return;
  }

  const regions = geoHierarchy[countryCode].regions;
  Object.keys(regions).forEach(regionName => {
    const opt = document.createElement("option");
    opt.value = regionName;
    opt.textContent = regionName;
    regionSelect.appendChild(opt);
  });

  regionSelect.disabled = false;

  // Center map on country (rough)
  if (countryCode === "RO") {
    map.flyTo({ center: [25.0, 46.0], zoom: 6 });
  } else if (countryCode === "DE") {
    map.flyTo({ center: [10.0, 51.0], zoom: 6 });
  }
});

// ---------------------------------------------------------------------
// 4. POPULATE CITIES WHEN REGION CHANGES
// ---------------------------------------------------------------------

regionSelect.addEventListener("change", () => {
  const countryCode = countrySelect.value;
  const regionName  = regionSelect.value;

  citySelect.innerHTML = '<option value="">Choose...</option>';
  citySelect.disabled = true;

  if (!countryCode || !regionName) return;
  const regionObj = geoHierarchy[countryCode].regions[regionName];
  if (!regionObj) return;

  regionObj.forEach(city => {
    const opt = document.createElement("option");
    opt.value = `${city.lng},${city.lat}`;
    opt.textContent = city.name;
    citySelect.appendChild(opt);
  });

  citySelect.disabled = false;

  // Center map on region (approx by first city)
  if (regionObj.length > 0) {
    const c0 = regionObj[0];
    map.flyTo({ center: [c0.lng, c0.lat], zoom: 7 });
  }
});

// ---------------------------------------------------------------------
// 5. CENTER MAP WHEN CITY CHANGES
// ---------------------------------------------------------------------

citySelect.addEventListener("change", () => {
  const value = citySelect.value;
  if (!value) return;
  const [lng, lat] = value.split(",").map(parseFloat);
  map.flyTo({ center: [lng, lat], zoom: 11 });
});

// ---------------------------------------------------------------------
// 6. RADIUS SELECTION (CHECKBOX + CIRCLE ON MAP CLICK)
// ---------------------------------------------------------------------

let radiusCenter = null;     // [lng, lat]
let radiusMarker = null;     // marker instance
let radiusSourceId  = "selection-radius";
let radiusFillId    = "selection-radius-fill";
let radiusOutlineId = "selection-radius-outline";

function drawRadiusCircle() {
  // Remove old source/layers if exist
  if (map.getLayer(radiusFillId)) map.removeLayer(radiusFillId);
  if (map.getLayer(radiusOutlineId)) map.removeLayer(radiusOutlineId);
  if (map.getSource(radiusSourceId)) map.removeSource(radiusSourceId);

  if (!radiusCenter) return;

  const radiusKm = parseFloat(radiusSelect.value);
  const centerPt = turf.point(radiusCenter);
  const circle   = turf.circle(centerPt, radiusKm, { steps: 80, units: "kilometers" });

  map.addSource(radiusSourceId, {
    type: "geojson",
    data: circle
  });

  map.addLayer({
    id: radiusFillId,
    type: "fill",
    source: radiusSourceId,
    paint: {
      "fill-color": "rgba(111, 66, 193, 0.15)",
      "fill-outline-color": "rgba(111, 66, 193, 0.8)"
    }
  });

  map.addLayer({
    id: radiusOutlineId,
    type: "line",
    source: radiusSourceId,
    paint: {
      "line-color": "rgba(111, 66, 193, 0.9)",
      "line-width": 2
    }
  });
}

// update circle when radius value changes
radiusSelect.addEventListener("change", () => {
  if (useRadiusChk.checked && radiusCenter) {
    drawRadiusCircle();
  }
});

// handle map clicks
map.on("click", (e) => {
  if (!useRadiusChk.checked) return;

  radiusCenter = [e.lngLat.lng, e.lngLat.lat];

  if (radiusMarker) radiusMarker.remove();
  radiusMarker = new mapboxgl.Marker({ color: "#6f42c1" })
    .setLngLat(radiusCenter)
    .addTo(map);

  drawRadiusCircle();
});

// when disabling radius, clear marker & circle
useRadiusChk.addEventListener("change", () => {
  if (!useRadiusChk.checked) {
    radiusCenter = null;
    if (radiusMarker) {
      radiusMarker.remove();
      radiusMarker = null;
    }
    if (map.getLayer(radiusFillId)) map.removeLayer(radiusFillId);
    if (map.getLayer(radiusOutlineId)) map.removeLayer(radiusOutlineId);
    if (map.getSource(radiusSourceId)) map.removeSource(radiusSourceId);
  }
});

// ---------------------------------------------------------------------
// 7. DISASTERS SOURCE + LAYER (FROM DATABASE)
// ---------------------------------------------------------------------

let disastersSourceId = "disasters-source";
let disastersLayerId  = "disasters-layer";

// we add source + layer once after map load
map.on("load", () => {
  map.addSource(disastersSourceId, {
    type: "geojson",
    data: { type: "FeatureCollection", features: [] }
  });

  // single circle layer, color based on type + severity
  map.addLayer({
    id: disastersLayerId,
    type: "circle",
    source: disastersSourceId,
    paint: {
      "circle-radius": [
        "interpolate", ["linear"], ["get", "severity_level"],
        1, 4,
        2, 7,
        3, 10
      ],
      "circle-color": [
  "match",
  ["get", "type"],
  "earthquake",           "#e74c3c",
  "flood",                "#3498db",
  "fire",                 "#e67e22",
  "major_road_accident",  "#f1c40f",
  "accident_explosion",   "#c0392b",
  "terror_attack",        "#8e44ad",
  "public_health",        "#9b59b6",
  "extreme_weather",      "#16a085",
  "#2ecc71"
],

      "circle-opacity": 0.85,
      "circle-stroke-width": 1,
      "circle-stroke-color": "#333"
    }
  });

  // popup on click
  map.on("click", disastersLayerId, (e) => {
    const f = e.features[0];
    const p = f.properties || {};
    new mapboxgl.Popup()
      .setLngLat(e.lngLat)
      .setHTML(`
        <strong>${p.title || "Event"}</strong><br>
        Type: ${p.type || "-"}<br>
        Severity: ${p.severity_level || "-"}<br>
        ${p.description ? `<small>${p.description}</small>` : ""}
      `)
      .addTo(map);
  });

  map.on("mouseenter", disastersLayerId, () => {
    map.getCanvas().style.cursor = "pointer";
  });
  map.on("mouseleave", disastersLayerId, () => {
    map.getCanvas().style.cursor = "";
  });
});

// ---------------------------------------------------------------------
// 8. GENERATE REPORT (CALL BACKEND WITH FILTERS)
// ---------------------------------------------------------------------

const generateBtn   = document.getElementById("generate-report");
const reportBox     = document.getElementById("report-box");
const reportContent = document.getElementById("report-content");

generateBtn.addEventListener("click", () => {
  const countryCode = countrySelect.value || "";
  const regionName  = regionSelect.value || "";
  const cityVal     = citySelect.value || "";
  const radiusKm    = parseFloat(radiusSelect.value);

  let centerLng = "";
  let centerLat = "";

  if (useRadiusChk.checked) {
    if (!radiusCenter) {
      alert("Radius mode is enabled. Please click on the map to choose the center.");
      return;
    }
    centerLng = radiusCenter[0];
    centerLat = radiusCenter[1];
  } else if (cityVal) {
    const parts = cityVal.split(",");
    centerLng = parseFloat(parts[0]);
    centerLat = parseFloat(parts[1]);
  }
  
 if (centerLng !== "" && centerLat !== "") {
  map.flyTo({
    center: [Number(centerLng), Number(centerLat)],
    zoom: 17,
    pitch: 70,      // 👈 tilt like CTRL + mouse drag
    bearing: 15,    // 👈 slight rotation (optional)
    speed: 0.7,     // smooth cinematic move
    curve: 1.5,
    essential: true
  });
}


  const params = new URLSearchParams({
    country: countryCode,
    region: regionName,
    city: cityVal ? citySelect.options[citySelect.selectedIndex].text : "",
    center_lng: centerLng,
    center_lat: centerLat,
    radius_km: useRadiusChk.checked ? radiusKm : ""
  });

  fetch("load_disasters.php?" + params.toString())
    .then(res => res.json())
    .then(payload => {
      if (!payload.success) {
        console.error("Backend error:", payload.error);
        alert("Error from server: " + (payload.error || "Unknown error"));
        return;
      }

      const disasters = payload.disasters || [];

      // build GeoJSON for map (if you use a disasters layer)
      const features = disasters.map(d => ({
        type: "Feature",
        geometry: {
          type: "Point",
          coordinates: [d.lng, d.lat]
        },
        properties: {
          type: d.type,
          severity_level: d.severity.level,
          severity_label: d.severity.label,
          title: d.title,
          description: d.description,
          start_time: d.start_time,
          distance_km: d.distance_km
        }
      }));

      const geojson = {
        type: "FeatureCollection",
        features
      };

      const src = map.getSource(disastersSourceId);
      if (src) src.setData(geojson);

      computeAndShowReport(disasters, radiusKm, !!useRadiusChk.checked);
    })
    .catch(err => {
      console.error("Error loading disasters:", err);
      alert("Error loading disasters from server.");
    });
});


// ---------------------------------------------------------------------
// 9. COMPUTE REPORT & PROFITABILITY
// ---------------------------------------------------------------------

function computeAndShowReport(disasters, radiusKm, radiusUsed) {
  const stats = {
    total: 0,
    earthquake: 0,
    flood: 0,
    fire: 0,
    accident_road: 0,
    accident_explosion: 0,
    public_health: 0,
    terror: 0,
    weather: 0
  };

  disasters.forEach(d => {
    const t = (d.type || "").toLowerCase();

    stats.total++;

    if (t === "earthquake") stats.earthquake++;
    else if (t === "flood") stats.flood++;
    else if (t === "fire") stats.fire++;
    else if (t === "major_road_accident") stats.accident_road++;
    else if (t === "accident_explosion") stats.accident_explosion++;
    else if (t === "public_health") stats.public_health++;
    else if (t === "terror_attack") stats.terror++;
    else if (t === "extreme_weather") stats.weather++;
  });

  // -------- BUILD SIMPLE REPORT HTML -------- //
  const radiusInfo = radiusUsed
    ? `Radius: ${radiusKm} km around selected point.`
    : `Filtered by country / region / city.`;

  const html = `
    <p><strong>${radiusInfo}</strong></p>
    <p><strong>Total incidents (last 12 months):</strong> ${stats.total}</p>

    <ul style="padding-left:18px; margin-top:8px;">
      <li>Earthquakes: ${stats.earthquake}</li>
      <li>Floods: ${stats.flood}</li>
      <li>Fires / wildfires: ${stats.fire}</li>
      <li>Road accidents: ${stats.accident_road}</li>
      <li>Explosions: ${stats.accident_explosion}</li>
      <li>Public health: ${stats.public_health}</li>
      <li>Terror attacks: ${stats.terror}</li>
      <li>Extreme weather: ${stats.weather}</li>
    </ul>
  `;

  document.getElementById("risk-summary-content").innerHTML = html;
  document.getElementById("risk-summary").style.display = "block";
}


</script>
</body>
</html>
