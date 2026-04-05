<?php require 'header.php'; ?>

<!-- ── HERO ─────────────────────────────────────────────────────────────── -->
<div class="photo-section">
    <img src="img/engine_hero.png" class="photo-bg" alt="Engine Hero">
    <div class="hero-text-block">
        <p class="eyebrow">POWERTRAIN</p>
        <h1 class="hero-headline gradient-text">V8 Twin-Turbo</h1>
        <p class="hero-sub">Engineering perfection distilled into 4.0 litres of pure fury.</p>
    </div>
</div>

<!-- ── SPECS ─────────────────────────────────────────────────────────────── -->
<div class="info-section">
    <p class="eyebrow" style="text-align:center">TECHNICAL SPECIFICATIONS</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">By The Numbers</h2>
    <div class="specs-grid">
        <div class="spec-item"><div class="spec-value">4.0<span class="spec-unit">L</span></div><div class="spec-label">Displacement</div></div>
        <div class="spec-item"><div class="spec-value">720<span class="spec-unit">HP</span></div><div class="spec-label">Peak Horsepower</div></div>
        <div class="spec-item"><div class="spec-value">620<span class="spec-unit">lb·ft</span></div><div class="spec-label">Peak Torque</div></div>
        <div class="spec-item"><div class="spec-value">2.9<span class="spec-unit">s</span></div><div class="spec-label">0–60 MPH</div></div>
        <div class="spec-item"><div class="spec-value">8,500<span class="spec-unit">rpm</span></div><div class="spec-label">Redline</div></div>
        <div class="spec-item"><div class="spec-value">217<span class="spec-unit">mph</span></div><div class="spec-label">Top Speed</div></div>
    </div>
</div>

<!-- ── OVERVIEW + ENGINE ANIMATION ──────────────────────────────────────── -->
<div class="overview-section">
    <div class="overview-inner">
        <div class="overview-text">
            <p class="eyebrow">PRECISION ENGINEERING</p>
            <h2 class="title">Built to Dominate</h2>
            <p class="text">The twin-turbo V8 sits mid-ship, centrally massing for a near-perfect 40:60 weight distribution. Every component, from the titanium connecting rods to the dry-sump lubrication system, has been machined to tolerances measured in microns.</p>
            <p class="text">A flat-plane crankshaft configuration delivers a spine-tingling exhaust note while enabling faster revving characteristics and higher redline capability compared to conventional V8 architectures.</p>
        </div>
        <!-- Awesome Engine Gauge -->
        <div class="overview-anim" id="engine-sim">
            <div class="anim-label">POWERTRAIN TELEMETRY</div>
            <svg class="gauge-svg" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                <!-- Background Ring -->
                <circle cx="150" cy="150" r="130" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="4"/>
                <!-- Gauge Face Ticks -->
                <g class="gauge-face" stroke="rgba(255,255,255,0.3)" stroke-width="2">
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(-120 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(-90 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(-60 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(-30 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(0 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(30 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(60 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(90 150 150)"/>
                    <line x1="150" y1="20" x2="150" y2="40" transform="rotate(120 150 150)" stroke="#ff4400"/>
                </g>
                <!-- Animated Arc -->
                <path class="gauge-path" d="M 36 220 A 130 130 0 1 1 264 220" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="12" stroke-linecap="round"/>
                <path class="gauge-glow" d="M 36 220 A 130 130 0 1 1 264 220" fill="none" stroke="url(#engineGrad)" stroke-width="12" stroke-linecap="round" stroke-dasharray="408" stroke-dashoffset="408"/>
                
                <defs>
                    <linearGradient id="engineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#ff9900"/>
                        <stop offset="80%" stop-color="#ff4400"/>
                        <stop offset="100%" stop-color="#ff0000"/>
                    </linearGradient>
                </defs>

                <!-- Swiping Needle -->
                <g class="gauge-needle" transform-origin="150 150">
                    <line x1="150" y1="150" x2="150" y2="40" stroke="white" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="150" cy="150" r="10" fill="#111" stroke="rgba(255,255,255,0.5)" stroke-width="1"/>
                </g>

                <!-- Digital RPM Readout -->
                <text x="150" y="195" text-anchor="middle" fill="white" font-family="Space Grotesk" font-size="32" font-weight="700" class="rpm-text">0</text>
                <text x="150" y="215" text-anchor="middle" fill="rgba(150,200,255,0.4)" font-family="Space Grotesk" font-size="10" letter-spacing="4">RPM</text>
            </svg>
            
            <!-- Shift Gear Indicators -->
            <div class="gear-row">
                <span class="gear-dot"></span><span class="gear-dot"></span><span class="gear-dot"></span>
                <span class="gear-dot"></span><span class="gear-dot"></span><span class="gear-dot"></span>
                <span class="gear-dot"></span><span class="gear-dot"></span>
            </div>
            <div class="anim-sublabel">V8 TWIN-TURBO · 4.0L</div>
        </div>
    </div>
</div>

<!-- ── FEATURES ──────────────────────────────────────────────────────────── -->
<div class="info-section" style="border-top:1px solid rgba(255,255,255,0.05)">
    <p class="eyebrow" style="text-align:center">KEY FEATURES</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Engineering Highlights</h2>
    <div class="features-grid">
        <div class="feature-item"><span class="feature-icon">⚡</span><h3>Flat-Plane Crank</h3><p class="text">Allows the engine to rev faster and produces a distinctive, high-pitched exhaust sound signature.</p></div>
        <div class="feature-item"><span class="feature-icon">🌡️</span><h3>Dry-Sump System</h3><p class="text">Ensures optimal lubrication under extreme G-forces during high-speed cornering and hard braking.</p></div>
        <div class="feature-item"><span class="feature-icon">💨</span><h3>Twin Scroll Turbos</h3><p class="text">Minimises turbo lag and delivers linear boost pressure throughout the entire rev range.</p></div>
        <div class="feature-item"><span class="feature-icon">🔧</span><h3>Titanium Internals</h3><p class="text">Forged titanium connecting rods and intake valves reduce reciprocating mass for quicker response.</p></div>
        <div class="feature-item"><span class="feature-icon">🖥️</span><h3>Adaptive ECU</h3><p class="text">Learning algorithms continuously optimise fuel and ignition maps based on driving conditions.</p></div>
        <div class="feature-item"><span class="feature-icon">🔊</span><h3>Active Exhaust</h3><p class="text">Variable valve system switches between stealth comfort mode and full race-track acoustics.</p></div>
    </div>
</div>

<!-- ── PREMIUM GALLERY ────────────────────────────────────────────────── -->
<div class="info-section gallery-section">
    <p class="eyebrow" style="text-align:center">TECHNICAL EXHIBIT</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">V8 Powerplant</h2>
    <div class="gallery-masonry">
        <div class="gallery-card tall">
            <img src="img/engine_hero.png" alt="Engine Block Detail">
            <div class="card-overlay">
                <p class="eyebrow">HEART</p>
                <h4>4.0L V8 Bi-Turbo</h4>
            </div>
        </div>
        <div class="gallery-card">
            <img src="img/engine_g1.png" alt="Intake System">
            <div class="card-overlay">
                <p class="eyebrow">AIRFLOW</p>
                <h4>Carbon Plenums</h4>
            </div>
        </div>
        <div class="gallery-card">
            <img src="img/engine_g2.png" alt="Exhaust Detail">
            <div class="card-overlay">
                <p class="eyebrow">EXHALE</p>
                <h4>Inconel Exhaust</h4>
            </div>
        </div>
        <div class="gallery-card wide">
            <img src="img/performance_hero.png" alt="Dyno Test">
            <div class="card-overlay">
                <p class="eyebrow">OUTPUT</p>
                <h4>Bench Tested at 720HP</h4>
            </div>
        </div>
    </div>
</div>


<script src="main.js?v=106"></script>
<script>
// ── Awesome Engine Animation ──────────────────────────────────────────────────
(function(){
  const glow    = document.querySelector('.gauge-glow');
  const needle  = document.querySelector('.gauge-needle');
  const rpmText = document.querySelector('.rpm-text');
  const dots    = document.querySelectorAll('.gear-dot');
  let loaded    = false;

  ScrollTrigger.create({
    trigger: '#engine-sim',
    start: 'top 75%',
    onEnter: () => {
      if(loaded) return;
      loaded = true;

      // Cinematic Engine Rev Sequence
      const tl = gsap.timeline();
      
      tl.to({val: 0}, {
        val: 8500, duration: 2.8, ease: 'power2.inOut',
        onUpdate: function() {
          const val = Math.round(this.targets()[0].val);
          const ratio = (val / 8500);
          rpmText.textContent = val.toLocaleString();
          gsap.set(needle, { rotation: -135 + (270 * ratio) });
          gsap.set(glow, { strokeDashoffset: 408 - (408 * ratio) });
          
          // Progressive Shift Lights
          dots.forEach((d, i) => {
            if(val > (1000 * i)) d.classList.add('active');
          });
        }
      })
      .to({val: 8500}, {
        val: 7200, duration: 1.2, ease: 'sine.inOut',
        onUpdate: function() {
          const val = Math.round(this.targets()[0].val);
          const ratio = (val / 8500); 
          rpmText.textContent = val.toLocaleString();
          gsap.set(needle, { rotation: -135 + (270 * ratio) });
          gsap.set(glow, { strokeDashoffset: 408 - (408 * ratio) });
        }
      });
    }
  });
})();
</script>

</body>
</html>
