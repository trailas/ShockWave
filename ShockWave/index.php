<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShockWave | Live Emergency Coordination</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Landing Page CSS (ABSOLUTE PATH) -->
    <link rel="stylesheet" href="/polihack/assets/css/home.css?v=3"> 
</head>
<body>

    <!-- ===================== NAVBAR ===================== -->
    <header class="sw-nav">
        <div class="sw-container sw-nav-inner">
            <div class="sw-logo">
                <span class="sw-logo-pill">⚡</span>
                <span class="sw-logo-text">ShockWave</span>
            </div>

            <nav class="sw-nav-links">
                <a href="#why">Why ShockWave</a>
                <a href="#how">How it works</a>
                <a href="map_disasters.php">Disaster Map</a>
                <a href="app_emergency_dispatch.php">Send Help</a>
            </nav>

            <div class="sw-nav-actions">
                <a href="app_emergency_dispatch.php" class="sw-btn sw-btn-ghost">Report incident</a>
                <a href="map_disasters.php" class="sw-btn sw-btn-small">Open Dashboard</a>
            </div>
        </div>
    </header>

    <!-- ===================== HERO ===================== -->
    <section class="sw-hero" id="top">
        <div class="sw-container sw-hero-inner">

            <div class="sw-hero-left">
                <p class="sw-badge">Critical infrastructure • Live monitoring</p>

                <h1 class="sw-hero-title">
                    Stay safe. <span>ShockWave</span> keeps your emergencies under control.
                </h1>

                <p class="sw-hero-sub">
                    Report incidents instantly, see nearby danger zones and coordinate help requests
                    with volunteers and authorities in real time — all in a single live command center.
                </p>

                <div class="sw-hero-actions">
                    <a href="map_disasters.php" class="sw-btn sw-btn-large">Open Disaster Map</a>
                    <a href="app_emergency_dispatch.php" class="sw-btn sw-btn-outline">Send Help Request</a>
                </div>

                <div class="sw-hero-metrics">
                    <div class="sw-metric">
                        <span class="sw-metric-label">Live incidents</span>
                        <span class="sw-metric-value">18</span>
                    </div>
                    <div class="sw-metric">
                        <span class="sw-metric-label">People assisted</span>
                        <span class="sw-metric-value">12.4K</span>
                    </div>
                    <div class="sw-metric">
                        <span class="sw-metric-label">Monitored zones</span>
                        <span class="sw-metric-value">98</span>
                    </div>
                </div>
            </div>

            <div class="sw-hero-right">
                <div class="sw-hero-card">
                    <img src="/polihack/assets/img/landing/disaster_hero.png" alt="ShockWave hero" class="sw-hero-img">
                </div>
            </div>

        </div>
    </section>

    <!-- ===================== WHY SHOCKWAVE ===================== -->
    <section class="sw-section sw-why" id="why">
        <div class="sw-container">
            <h2 class="sw-section-title">
                Why Choose <span>ShockWave?</span>
            </h2>
            <p class="sw-section-sub">
                Our platform turns fragmented emergency information into a clear, real-time operating picture
                for citizens, volunteers and authorities.
            </p>

            <div class="sw-features-grid">

                <article class="sw-feature">
                    <div class="sw-feature-icon">⚠️</div>
                    <h3>Instant alerts</h3>
                    <p>See live incident areas on the map, danger heat maps and evolving risk zones in seconds.</p>
                </article>

                <article class="sw-feature">
                    <div class="sw-feature-icon">📤</div>
                    <h3>One-tap reporting</h3>
                    <p>Send structured emergency reports with geolocation, type of incident and urgency level.</p>
                </article>

                <article class="sw-feature">
                    <div class="sw-feature-icon">👥</div>
                    <h3>Community power</h3>
                    <p>Volunteers can opt-in to receive alerts and help nearby users until official teams arrive.</p>
                </article>

                <article class="sw-feature">
                    <div class="sw-feature-icon">🏠</div>
                    <h3>Safe shelters</h3>
                    <p>Discover and add verified shelters, medical points and safe zones during disasters.</p>
                </article>

                <article class="sw-feature">
                    <div class="sw-feature-icon">📡</div>
                    <h3>Live threat feed</h3>
                    <p>AI-curated feed that aggregates alerts from multiple trusted sources in real time.</p>
                </article>

                <article class="sw-feature">
                    <div class="sw-feature-icon">🛡️</div>
                    <h3>Authority dashboard</h3>
                    <p>Analytics, routing tools and coordination view designed for emergency operators.</p>
                </article>

            </div>
        </div>
    </section>

    <!-- ===================== HOW IT WORKS ===================== -->
    <section class="sw-section sw-how" id="how">
        <div class="sw-container">
            <h2 class="sw-section-title">How ShockWave Works</h2>
            <p class="sw-section-sub">
                Three simple layers keep everyone in sync when every second matters.
            </p>

            <div class="sw-steps">

                <article class="sw-step-card">
                    <div class="sw-step-number">01</div>
                    <h3>Civilian layer</h3>
                    <p>Civilians submit emergencies, share location, mark shelters and signal available resources.</p>
                    <ul>
                        <li>Rapid emergency report form</li>
                        <li>Live position & route estimation</li>
                        <li>Nearby shelters & safe spots</li>
                    </ul>
                </article>

                <article class="sw-step-card">
                    <div class="sw-step-number">02</div>
                    <h3>Community layer</h3>
                    <p>Volunteers opt-in to help, respond to alerts and update shelter capacity in real time.</p>
                    <ul>
                        <li>Volunteer status & availability</li>
                        <li>Closest requests first</li>
                        <li>Safe-check confirmations</li>
                    </ul>
                </article>

                <article class="sw-step-card">
                    <div class="sw-step-number">03</div>
                    <h3>Command layer</h3>
                    <p>Authorities see a unified dashboard with incidents, teams, shelters and routes.</p>
                    <ul>
                        <li>Live incident map & filters</li>
                        <li>Dispatch tools & analytics</li>
                        <li>Exportable reports</li>
                    </ul>
                </article>

            </div>
        </div>
    </section>

    <!-- ===================== CTA FINALĂ ===================== -->
    <section class="sw-section sw-cta">
        <div class="sw-container sw-cta-inner">
            <div class="sw-cta-text">
                <h2>Be ready when it matters most.</h2>
                <p>
                    Turn your region into a connected emergency network — with citizens, volunteers
                    and operators on the same page.
                </p>
            </div>
            <div class="sw-cta-actions">
                <a href="map_disasters.php" class="sw-btn sw-btn-large">Explore Live Map</a>
                <a href="app_emergency_dispatch.php" class="sw-btn sw-btn-outline">Submit a Test Request</a>
            </div>
        </div>
    </section>

    <!-- ===================== FOOTER ===================== -->
    <footer class="sw-footer">
        <div class="sw-container sw-footer-inner">
            <span>© <?php echo date('Y'); ?> ShockWave. Built for rapid emergency coordination.</span>
            <span class="sw-footer-links">
                <a href="#top">Back to top</a>
                <a href="map_disasters.php">Operator view</a>
            </span>
        </div>
    </footer>

</body>
</html>
