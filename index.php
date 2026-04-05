<?php require 'header.php'; ?>

    <!-- Image Sequence Container -->
    <section id="sequence-container">
        <canvas id="sequence-canvas"></canvas>
    </section>

    <!-- Additional Canvas Sections -->
    <div class="content-wrapper">
        
        <!-- Discover Section (Slideshow) -->
        <div class="photo-section" id="home-discover">
            <div class="slideshow-container">
                <img src="img/discover_hero.png" class="photo-bg slide active" alt="Discover 1">
                <img src="img/engine_hero.png" class="photo-bg slide" alt="Discover 2">
                <img src="img/tech_hero.png" class="photo-bg slide" alt="Discover 3">
            </div>
            <div class="photo-overlay-card">
                <h2 class="title gradient-text">Unveil the Design</h2>
                <p class="text">Every contour crafted for precision. Experience the harmony of aggressive aesthetics and elegant contours.</p>
            </div>
        </div>

        <!-- Performance Section (Motion Graphics) -->
        <div class="motion-section" id="home-performance">
            <div class="scroll-wrapper">
                <h1 class="huge-text scroll-text-left">PURE POWER</h1>
                <h1 class="huge-text scroll-text-right outline-text">1000 HORSEPOWER</h1>
            </div>
            <div class="motion-desc">
                <p class="text">Unleash untamed performance. Precision dynamics merge with electric instantaneous torque in a symphony of engineered perfection.</p>
            </div>
        </div>

        <!-- Technology Section (Motion Graphics) -->
        <div class="motion-section" id="home-tech">
            <h2 class="title motion-title">System Integration</h2>
            <div class="tech-grid">
                <div class="tech-card fly-up">
                    <h3 class="gradient-text">Adaptive AI</h3>
                    <p class="text">Connecting driver and machine as one entity.</p>
                </div>
                <div class="tech-card fly-up">
                    <h3 class="gradient-text">Telemetry</h3>
                    <p class="text">Live tracking and 4D suspension mapping.</p>
                </div>
                <div class="tech-card fly-up">
                    <h3 class="gradient-text">Aero Active</h3>
                    <p class="text">Downforce adjusting dynamically.</p>
                </div>
            </div>
        </div>

        <!-- NEW: Performance Stats (Counters) -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value" data-target="1000">0</div>
                    <div class="stat-label">Horsepower</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" data-target="2.1">0</div>
                    <div class="stat-label">0-100 KM/H</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" data-target="350">0</div>
                    <div class="stat-label">Top Speed (KM/H)</div>
                </div>
            </div>
        </div>

        <!-- NEW: Evolutionary Engineering (Split Section) -->
        <div class="split-section">
            <div class="split-image">
                <img src="img/engine_hero.png" alt="Engineering Hub">
            </div>
            <div class="split-content">
                <p class="eyebrow">DNA OF SPEED</p>
                <h2 class="title">Evolutionary Engineering</h2>
                <p class="text">Born from the track, refined for the soul. Every component is weight-optimized and stress-tested to push the boundaries of what is possible on four wheels.</p>
                <p class="text">From the mid-mounted powertrain to the active aerodynamic surfaces, the Auto 3D is a testament to the pursuit of perfection.</p>
            </div>
        </div>

        <!-- NEW: Gallery Masonry -->
        <div class="gallery-section">
            <h2 class="title align-center">The Details</h2>
            <div class="gallery-grid">
                <div class="gallery-item"><img src="img/engine_g1.png" alt="Detail 1"></div>
                <div class="gallery-item"><img src="img/engine_g2.png" alt="Detail 2"></div>
                <div class="gallery-item"><img src="img/wheels_hero.png" alt="Detail 3"></div>
                <div class="gallery-item"><img src="img/aero_hero.png" alt="Detail 4"></div>
            </div>
        </div>

        <!-- NEW: Final CTA / Footer -->
        <footer class="main-footer">
            <div class="footer-inner">
                <div class="footer-brand">
                    <h2 class="nav-brand">Auto 3D</h2>
                    <p class="text">Defining the future of interaction and automotive excellence.</p>
                </div>
                <div class="footer-links">
                    <div class="link-col">
                        <h4>Vehicle</h4>
                        <a href="engine.php">Engine</a>
                        <a href="wheels.php">Wheels</a>
                        <a href="aero.php">Aero</a>
                    </div>
                </div>
                <div class="footer-newsletter">
                    <p class="eyebrow">NEWSLETTER</p>
                    <div class="newsletter-wrap">
                        <input type="email" placeholder="Enter your email">
                        <button class="btn-cta">JOIN</button>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; 2026 Auto 3D Experience. All rights reserved.
            </div>
        </footer>


    </div>

    <!-- Fixed Overlay Slideshow -->
    <div class="fixed-sequence-overlay">
        <div class="overlay-item">
            <p class="eyebrow">Aerodynamics</p>
            <h2 class="title">Sculpted by Efficiency</h2>
        </div>
    </div>

    <!-- Custom JS -->
    <script src="main.js?v=106"></script>
</body>
</html>
