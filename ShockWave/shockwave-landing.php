<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en"
      class="layout-navbar-fixed layout-menu-fixed layout-compact"
      data-bs-theme="light"
      data-assets-path="../assets/"
      data-template="vertical-menu-template">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ShockWave – Emergency Intelligence Platform</title>

  <!-- Vuexy CSS -->
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

  <!-- Mapbox -->
  <link href='https://api.mapbox.com/mapbox-gl-js/v3.1.2/mapbox-gl.css' rel='stylesheet' />
  <script src='https://api.mapbox.com/mapbox-gl-js/v3.1.2/mapbox-gl.js'></script>

  <style>
  html:not(.layout-footer-fixed) .content-wrapper {
    padding-bottom: 0 !important;
    margin-top: -60px !important;
  }

  /* HERO MAP */
  #hero-map-section {
    position: relative;
    height: 75vh;
    min-height: 550px;
    border-radius: 1.5rem;
    overflow: hidden;
    box-shadow: 0 25px 85px rgba(0,0,0,0.35);
  }
  #map { width:100%; height:100%; }

  .hero-button {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    padding: 1.1rem 2.6rem;
    border-radius: 50px;
    background: #6c5ce7;
    color: white;
    font-size: 1.1rem;
    font-weight: 600;
    display: flex; align-items:center; gap:12px;
    box-shadow: 0 10px 35px rgba(108,92,231,0.6);
    transition: 0.25s;
    border: none;
  }
  .hero-button:hover { transform: translate(-50%,-50%) scale(1.05); }

  .pulse-dot {
    width: 12px; height: 12px;
    background: #2ecc71;
    border-radius: 50%;
    box-shadow: 0 0 0 6px rgba(46,204,113,0.45);
    position: relative;
  }
  .pulse-dot::after {
    content:"";
    position:absolute; inset:0;
    border-radius:inherit;
    animation:pulseRing 1.4s infinite;
    border:2px solid rgba(46,204,113,0.6);
  }
  @keyframes pulseRing {
    from { transform:scale(1); opacity:1; }
    to   { transform:scale(1.8); opacity:0; }
  }

  /* WHY CHOOSE */
  .why-card {
    border-radius: 1rem;
    padding: 1.8rem;
    border: 1px solid #d9d9ef;
    background: white;
    transition: 0.25s;
    box-shadow: 0 18px 45px rgba(15,23,42,0.08);
    height: 100%;
  }
  .why-card:hover { transform: translateY(-6px); }

  .why-icon {
    width:52px;height:52px;
    border-radius:12px;
    background:#ecebff;
    font-size:28px;
    display:flex;align-items:center;justify-content:center;
    margin-bottom:1rem;
  }

  /* FEATURES */
  .feature-panel {
    border-radius:1.5rem;
    padding:1.5rem;
    display:flex;gap:1.2rem;
    background:white;
    border:1px solid #ddd;
    box-shadow:0 18px 50px rgba(0,0,0,0.15);
    transition:0.25s;
  }
  .feature-panel:hover { transform:translateY(-8px) rotate3d(1,0.2,0,-5deg); }

  .feature-panel img {
    width:135px;height:135px;object-fit:cover;
    border-radius:1.2rem;
  }

  /* HOW */
  .layer-card {
    padding:2rem;
    border-radius:1.2rem;
    border:1px solid #d0d0ec;
    background:white;
    box-shadow:0 18px 45px rgba(0,0,0,0.12);
    transition:0.25s;
  }
  .layer-card:hover { transform:translateY(-5px); }

  .layer-pill {
    width:40px;height:40px;border-radius:50%;
    background:#6c5ce7;color:white;
    display:flex;align-items:center;justify-content:center;
    margin-bottom:1rem;font-weight:600;
  }
  
  .hero-button.fade-out {
  opacity: 0;
  transform: translate(-50%, -50%) scale(0.9);
  transition: opacity 0.5s ease, transform 0.5s ease;
}

  </style>

</head>

<body>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">

    <!-- MENU -->
    <div class="layout-page">
      <?php include './menu.php'; ?>

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

          <!-- HERO -->
          <section class="mb-5 mt-3">
            <div id="hero-map-section">
              <div id="map"></div>

              <button id="exploreShockwaveBtn" class="hero-button">
                <span class="pulse-dot"></span> Explore ShockWave
              </button>
            </div>
          </section>

          <!-- WHY -->
          <section id="why" class="pt-4 pb-4">
            <h2 class="mb-4">Why Choose <span class="text-primary">ShockWave</span>?</h2>

            <div class="row g-4">

              <div class="col-md-6 col-xl-4">
                <div class="why-card">
                  <div class="why-icon">⚠️</div>
                  <h5>Instant alerts</h5>
                  <p>Live incident areas, heatmaps & evolving risk zones.</p>
                </div>
              </div>

              <div class="col-md-6 col-xl-4">
                <div class="why-card">
                  <div class="why-icon">📤</div>
                  <h5>One-tap reporting</h5>
                  <p>Submit structured reports with location & urgency.</p>
                </div>
              </div>

              <div class="col-md-6 col-xl-4">
                <div class="why-card">
                  <div class="why-icon">👥</div>
                  <h5>Community power</h5>
                  <p>Volunteers assist nearby users before teams arrive.</p>
                </div>
              </div>

              <div class="col-md-6 col-xl-4">
                <div class="why-card">
                  <div class="why-icon">🏠</div>
                  <h5>Safe shelters</h5>
                  <p>Find verified shelters and medical points.</p>
                </div>
              </div>

              <div class="col-md-6 col-xl-4">
                <div class="why-card">
                  <div class="why-icon">📡</div>
                  <h5>Live threat feed</h5>
                  <p>AI-curated alerts from trusted sources.</p>
                </div>
              </div>

              <div class="col-md-6 col-xl-4">
                <div class="why-card">
                  <div class="why-icon">🛡️</div>
                  <h5>Authority dashboard</h5>
                  <p>Routing, analytics & unified response tools.</p>
                </div>
              </div>

            </div>
          </section>
        
        <section id="features" class="mt-5">
          <div class="container-xxl">
        
            <h2 class="mb-4">What You Can Do With ShockWave</h2>
        
            <!-- ===================== FILLED PILLS ===================== -->
            <ul class="nav nav-pills mb-4 justify-content-center" role="tablist">
        
              <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#feat-map">🗺️ Live Map</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#feat-report">🚑 Reports</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#feat-threats">📡 Area analysis</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#feat-dashboard">🛡️ Dashboard</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#feat-shelters">🏠 Shelters</button></li>
              <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#feat-volunteers">👥 Volunteers</button></li>
              <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="pill" data-bs-target="#feat-risk">
                    📰 Informative posts - Future Development
                  </button>
                </li>

        
            </ul>
        
            <!-- ===================== CONTENT BELOW PILLS ===================== -->
            <div class="tab-content p-4 border rounded bg-white shadow-sm">
        
              <!-- MAP -->
              <div class="tab-pane fade show active" id="feat-map">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/map_disaster_new.jpg" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4 class="mb-2">Live Incident Map</h4>
                    <p class="text-muted">Real-time 3D map of disasters, alerts and evolving danger zones.</p>
                  </div>
                </div>
              </div>
        
              <!-- REPORTS -->
              <div class="tab-pane fade" id="feat-report">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/emergency_request_n.jpg" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4>Emergency Reports</h4>
                    <p class="text-muted">Submit structured incident reports instantly, with location & urgency.</p>
                  </div>
                </div>
              </div>
        
              <!-- THREATS -->
              <div class="tab-pane fade" id="feat-threats">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/insurance_new.jpg" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4>Area analysis</h4>
                    <p class="text-muted">Area information based on the incidents, location and urgency.</p>
                  </div>
                </div>
              </div>
        
              <!-- DASHBOARD -->
              <div class="tab-pane fade" id="feat-dashboard">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/dash_auth_n.jpg" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4>Authority Dashboard</h4>
                    <p class="text-muted">Coordinate teams, view incidents, and analyze trends in real-time.</p>
                  </div>
                </div>
              </div>
        
              <!-- SHELTERS -->
              <div class="tab-pane fade" id="feat-shelters">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/resource_n.jpg" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4>Shelters Map</h4>
                    <p class="text-muted">Find safe zones, hospitals, shelters, and evacuation points instantly.</p>
                  </div>
                </div>
              </div>
        
              <!-- VOLUNTEERS -->
              <div class="tab-pane fade" id="feat-volunteers">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/help_request_n.jpg" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4>Volunteer Layer</h4>
                    <p class="text-muted">Coordinate civilian responders who offer help before responders arrive.</p>
                  </div>
                </div>
              </div>
        
              <!-- RISK INDEX -->
              <div class="tab-pane fade" id="feat-risk">
                <div class="row align-items-center">
                  <div class="col-lg-8">
                    <img src="../assets/img/landing_page/article.png" class="img-fluid rounded shadow w-100">
                  </div>
                  <div class="col-lg-4">
                    <h4>Informative posts - Future Development</h4>
                    <p class="text-muted">Machine learning predicts danger levels and risk zones.</p>
                  </div>
                </div>
              </div>
        
            </div>
          </div>
        </section>

          <!-- HOW -->
          <section id="how" class="mt-5 mb-5">
            <h2 class="mb-4">How ShockWave Works</h2>

            <div class="row g-4">
              <div class="col-lg-4">
                <div class="layer-card"><div class="layer-pill">01</div>
                  <h5>Civilian Layer</h5><p>Users submit emergencies & see shelters.</p>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="layer-card"><div class="layer-pill">02</div>
                  <h5>Community Layer</h5><p>Volunteers help nearby users.</p>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="layer-card"><div class="layer-pill">03</div>
                  <h5>Command Layer</h5><p>Authorities see unified analytics.</p>
                </div>
              </div>
            </div>
          </section>

        </div>
      </div>
      
<!-- ===================== SHOCKWAVE ADVANCED FOOTER (LIGHT GREY) ===================== -->
<footer class="footer bg-light pt-6 pb-4 mt-5" style="border-top: 1px solid #e2e2e2;">
  <div class="container-xxl">

    <div class="row mb-5">

      <!-- BRAND -->
      <div class="col-12 col-md-4 mb-4">
        <h3 class="fw-bold mb-3 d-flex align-items-center text-dark">
          <span class="app-brand-logo demo">
        <i class="ti tabler-alert-triangle" style="font-size:32px;color:#7367f0;"></i>
      </span>
      <span class="app-brand-text demo menu-text fw-bold ms-2" style="margin-bottom: 10px;">ShockWave</span>
        </h3>
        <p class="text-muted">
          Real-time emergency intelligence platform that improves response times,
          enhances coordination, and keeps communities safe during critical events.
        </p>
      </div>

      <!-- EXPLORE -->
      <div class="col-6 col-md-2 mb-4">
        <h5 class="text-dark mb-3">Explore</h5>
        <ul class="list-unstyled">
          <li><a class="footer-link-light d-block mb-2" href="#top">Home</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#why">Why ShockWave</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#features">Features</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#how">How it works</a></li>
          <li><a class="footer-link-light d-block" href="map_disasters.php">Live Map</a></li>
        </ul>
      </div>

      <!-- PRODUCT -->
      <div class="col-6 col-md-2 mb-4">
        <h5 class="text-dark mb-3">Product</h5>
        <ul class="list-unstyled">
          <li><a class="footer-link-light d-block mb-2" href="#">Emergency Reports</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#">Shelter Listings</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#">Volunteer Mode</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#">Authority Console</a></li>
          <li><a class="footer-link-light d-block" href="#">AI Risk Index</a></li>
        </ul>
      </div>

      <!-- RESOURCES -->
      <div class="col-6 col-md-2 mb-4">
        <h5 class="text-dark mb-3">Resources</h5>
        <ul class="list-unstyled">
          <li><a class="footer-link-light d-block mb-2" href="#">API Documentation</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#">Privacy & Security</a></li>
          <li><a class="footer-link-light d-block mb-2" href="#">Support Center</a></li>
          <li><a class="footer-link-light d-block" href="#">Status Page</a></li>
        </ul>
      </div>

      <!-- CONTACT -->
      <div class="col-6 col-md-2 mb-4">
        <h5 class="text-dark mb-3">Contact</h5>
        <ul class="list-unstyled">
          <li class="footer-link-light mb-2">support@shockwave.app</li>
          <li class="footer-link-light mb-2">Emergency hotline: <strong>112</strong></li>
          <li class="footer-link-light">Developer team</li>
        </ul>
      </div>

    </div>

    <!-- COPYRIGHT LINE -->
    <div class="pt-3 mt-4 text-center text-muted small" style="border-top: 1px solid #e0e0e0;">
      © <?= date('Y') ?> ShockWave — Built for rapid emergency coordination.
    </div>

  </div>
</footer>

<!-- FOOTER STYLE BOOST -->
<style>
  footer.footer {
    background: #f4f4f6 !important; /* Light modern grey */
  }

  .footer-link-light {
    color: #6c6c6c;
    transition: 0.2s;
  }
  .footer-link-light:hover {
    color: #333;
    padding-left: 5px;
  }

  footer h5 {
    font-weight: 600;
  }

  footer p {
    font-size: 14.5px;
  }
</style>

    </div>
  </div>
</div>

<script>
mapboxgl.accessToken = <?php echo json_encode(getenv("MAPBOX_ACCESS_TOKEN") ?: "YOUR_MAPBOX_ACCESS_TOKEN"); ?>;

const map = new mapboxgl.Map({
  container: "map",
  style: "mapbox://styles/sebitr/cmiu04p9g002x01qs7fw503qu",
  center: [25, 46],
  zoom: 5,
  pitch: 0,
  bearing: 0
});

map.addControl(new mapboxgl.NavigationControl());

document.getElementById("exploreShockwaveBtn").onclick = async () => {
    
    const btn = document.getElementById("exploreShockwaveBtn");
    btn.classList.add("fade-out");
    setTimeout(() => btn.style.display = "none", 500);


  await map.flyTo({
    center: [-74.0060, 40.7128],
    zoom: 15,
    pitch: 75,
    bearing: 35,
    speed: 0.7,
    curve: 1.4,
    duration: 6500, 
    essential: true
  });

  setTimeout(() => {
    document.getElementById("why").scrollIntoView({ behavior: "smooth" });
  }, 7500);
};
</script>

</body>
</html>
