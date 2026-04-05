<?php require 'header.php'; ?>

<!-- ── HERO ─────────────────────────────────────────────────────────────── -->
<div class="photo-section">
    <img src="img/aero_hero.png" class="photo-bg" alt="Aero Hero">
    <div class="hero-text-block align-center">
        <p class="eyebrow">AERODYNAMICS</p>
        <h1 class="hero-headline gradient-text">Air Management</h1>
        <p class="hero-sub">800 kg of downforce at 150 mph. Air is your most powerful ally.</p>
    </div>
</div>

<!-- ── SPECS ─────────────────────────────────────────────────────────────── -->
<div class="info-section">
    <p class="eyebrow" style="text-align:center">TECHNICAL SPECIFICATIONS</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Downforce Data</h2>
    <div class="specs-grid">
        <div class="spec-item"><div class="spec-value">800<span class="spec-unit">kg</span></div><div class="spec-label">Downforce @ 150mph</div></div>
        <div class="spec-item"><div class="spec-value">0.28</div><div class="spec-label">Drag Coefficient (Cd)</div></div>
        <div class="spec-item"><div class="spec-value">Active</div><div class="spec-label">Rear Wing Mode</div></div>
        <div class="spec-item"><div class="spec-value">CF</div><div class="spec-label">Body Material</div></div>
        <div class="spec-item"><div class="spec-value">3</div><div class="spec-label">Active Aero Surfaces</div></div>
        <div class="spec-item"><div class="spec-value">100<span class="spec-unit">ms</span></div><div class="spec-label">Wing Response Time</div></div>
    </div>
</div>

<!-- ── OVERVIEW + AERO WIND TUNNEL ANIMATION ────────────────────────────── -->
<div class="overview-section">
    <div class="overview-inner">
        <div class="overview-text">
            <p class="eyebrow">CARBON ARCHITECTURE</p>
            <h2 class="title">Form Follows Force</h2>
            <p class="text">Every surface is a functional aerodynamic device. From the aggressive front splitter that manages underfloor pressure to the full-length venturi tunnels that generate ground effect downforce, nothing is decorative.</p>
            <p class="text">The active rear wing responds in 100 milliseconds, adjusting angle-of-attack based on speed, braking intensity, and cornering load.</p>
        </div>
        <!-- Wind Tunnel Simulation -->
        <div class="overview-anim" id="aero-sim">
            <div class="anim-label">FLUID DYNAMICS SIMULATION</div>
            <svg class="aero-svg" viewBox="0 0 500 300" xmlns="http://www.w3.org/2000/svg">
                <!-- Car Silhouette -->
                <path d="M 50 200 L 50 185 Q 80 170 120 160 L 200 140 Q 250 130 300 145 L 420 165 L 420 200 Q 350 205 300 203 Q 220 210 200 203 L 50 200 Z"
                      fill="rgba(255,255,255,0.01)" stroke="rgba(255,255,255,0.15)" stroke-width="1.5"/>
                <!-- Front Splitter -->
                <rect x="30" y="196" width="40" height="4" rx="2" fill="rgba(80,160,255,0.4)"/>
                <!-- Wheels -->
                <circle cx="120" cy="200" r="28" fill="rgba(20,20,20,0.9)" stroke="rgba(255,255,255,0.2)" stroke-width="2"/>
                <circle cx="120" cy="200" r="10" fill="rgba(255,255,255,0.1)"/>
                <circle cx="340" cy="200" r="28" fill="rgba(20,20,20,0.9)" stroke="rgba(255,255,255,0.2)" stroke-width="2"/>
                <circle cx="340" cy="200" r="10" fill="rgba(255,255,255,0.1)"/>

                <!-- Active Wing -->
                <g class="active-wing-group" transform-origin="380 157">
                    <rect x="375" y="145" width="60" height="6" rx="3" fill="rgba(255,255,255,0.6)" class="wing-element"/>
                    <line x1="390" y1="151" x2="390" y2="185" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/>
                    <line x1="420" y1="158" x2="420" y2="185" stroke="rgba(255,255,255,0.1)" stroke-width="1.5"/>
                </g>

                <!-- Dynamic Streamlines -->
                <g class="streamlines">
                    <path class="air-path" d="M -20 40  Q 120 30  250 50  Q 380 70  520 45"  fill="none" stroke="rgba(0,180,255,0.5)" stroke-width="1.5"/>
                    <path class="air-path" d="M -20 70  Q 110 60  240 85  Q 370 100 520 75"  fill="none" stroke="rgba(0,180,255,0.4)" stroke-width="1.5"/>
                    <path class="air-path" d="M -20 100 Q 100 90  230 115 Q 360 130 520 110" fill="none" stroke="rgba(0,180,255,0.3)" stroke-width="1"/>
                    <path class="air-path" d="M -20 125 Q 90  120 210 140 Q 330 155 520 135" fill="none" stroke="rgba(0,180,255,0.2)" stroke-width="1"/>
                    
                    <path class="air-path" d="M -20 225 Q 120 220 250 215 Q 380 218 520 225" fill="none" stroke="rgba(255,100,0,0.5)" stroke-width="1.5"/>
                    <path class="air-path" d="M -20 245 Q 110 240 240 235 Q 370 242 520 245" fill="none" stroke="rgba(255,100,0,0.3)" stroke-width="1"/>
                </g>

                <!-- Metadata -->
                <text x="250" y="280" text-anchor="middle" fill="rgba(255,255,255,0.2)" font-family="Space Grotesk" font-size="10" letter-spacing="4">TUNNEL MODE: 154 MPH</text>
            </svg>
            <div class="anim-sublabel">REAL-TIME FLUID COMPUTATION</div>
        </div>
    </div>
</div>

<!-- ── FEATURES ──────────────────────────────────────────────────────────── -->
<div class="info-section" style="border-top:1px solid rgba(255,255,255,0.05)">
    <p class="eyebrow" style="text-align:center">KEY FEATURES</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Aero Highlights</h2>
    <div class="features-grid">
        <div class="feature-item"><span class="feature-icon">🛩️</span><h3>Active Rear Wing</h3><p class="text">Servo-actuated wing adjusts pitch for drag reduction on straights and bite in corners.</p></div>
        <div class="feature-item"><span class="feature-icon">🌊</span><h3>Venturi Floor</h3><p class="text">Ground-effect tunnels generate passive downforce at all speeds without drag penalty.</p></div>
        <div class="feature-item"><span class="feature-icon">⬇️</span><h3>Carbon Splitter</h3><p class="text">Wide front splitter manages bow-wave pressure to reduce front-end lift at speed.</p></div>
        <div class="feature-item"><span class="feature-icon">💨</span><h3>Active Brake Flaps</h3><p class="text">Deployable flaps increase drag coefficient instantly during hard braking events.</p></div>
        <div class="feature-item"><span class="feature-icon">🪢</span><h3>DRS Mode</h3><p class="text">Drag Reduction System flattens the rear wing for a top-speed increase of up to 18 mph.</p></div>
        <div class="feature-item"><span class="feature-icon">📐</span><h3>Adaptive Ride Height</h3><p class="text">Body lowers 25mm at highway speed to optimise ground clearance and balance.</p></div>
    </div>
</div>

<!-- ── PREMIUM GALLERY ────────────────────────────────────────────────── -->
<div class="info-section gallery-section">
    <p class="eyebrow" style="text-align:center">TECHNICAL EXHIBIT</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Aerodynamic Form</h2>
    <div class="gallery-masonry">
        <div class="gallery-card tall">
            <img src="img/aero_hero.png" alt="Active Wing Detail">
            <div class="card-overlay">
                <p class="eyebrow">STABILITY</p>
                <h4>Active Rear Wing</h4>
            </div>
        </div>
        <div class="gallery-card">
            <img src="img/discover_hero.png" alt="Front Splitter">
            <div class="card-overlay">
                <p class="eyebrow">PRESSURE</p>
                <h4>Carbon Splitter</h4>
            </div>
        </div>
        <div class="gallery-card">
            <img src="img/tech_hero.png" alt="Underfloor Tunnels">
            <div class="card-overlay">
                <p class="eyebrow">GROUND EFFECT</p>
                <h4>Venturi G1</h4>
            </div>
        </div>
        <div class="gallery-card wide">
            <img src="img/performance_hero.png" alt="Bodywork Detail">
            <div class="card-overlay">
                <p class="eyebrow">LAMINAR FLOW</p>
                <h4>Sculpted Carbon Fiber</h4>
            </div>
        </div>
    </div>
</div>


<script src="main.js?v=106"></script>
<script>
// ── Awesome Aero Animation ────────────────────────────────────────────────────
(function(){
  const paths = document.querySelectorAll('.air-path');
  const wing  = document.querySelector('.active-wing-group');
  let loaded  = false;

  paths.forEach((p, i) => {
    // Basic fallback for getTotalLength if SVG is not yet fully rendered in some browsers
    const len = p.getTotalLength ? p.getTotalLength() : 450;
    p.style.strokeDasharray = len;
    p.style.strokeDashoffset = len;
  });

  ScrollTrigger.create({
    trigger: '#aero-sim',
    start: 'top 75%',
    onEnter: () => {
      if(loaded) return;
      loaded = true;

      // Cinematic draw-in of the lines
      gsap.to(paths, { strokeDashoffset: 0, duration: 2, stagger: 0.1, ease: 'power2.out' });

      // Persistent "Wind Tunnel" flow effect
      setTimeout(() => {
        paths.forEach(p => {
          const len = p.getTotalLength ? p.getTotalLength() : 450;
          gsap.fromTo(p, 
            { strokeDashoffset: len }, 
            { strokeDashoffset: -len, duration: 4, repeat: -1, ease: 'none', delay: Math.random() * 2 }
          );
        });
      }, 2500);

      // Active Wing oscillation (representing dynamic load adjustment)
      gsap.to(wing, { rotation: 12, duration: 1.5, repeat: -1, yoyo: true, ease: 'sine.inOut', transformOrigin: '380px 157px' });
    }
  });
})();
</script>
</body>
</html>
