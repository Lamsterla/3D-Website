<?php require 'header.php'; ?>

<!-- ── HERO ─────────────────────────────────────────────────────────────── -->
<div class="photo-section">
    <img src="img/wheels_hero.png" class="photo-bg" alt="Wheels Hero">
    <div class="hero-text-block align-right">
        <p class="eyebrow">ROLLING STOCK</p>
        <h1 class="hero-headline gradient-text">Carbon Alloys</h1>
        <p class="hero-sub">Forged from a single billet, engineered to save every gram.</p>
    </div>
</div>

<!-- ── SPECS ─────────────────────────────────────────────────────────────── -->
<div class="info-section">
    <p class="eyebrow" style="text-align:center">TECHNICAL SPECIFICATIONS</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Wheel Architecture</h2>
    <div class="specs-grid">
        <div class="spec-item"><div class="spec-value">21<span class="spec-unit">"</span></div><div class="spec-label">Front Diameter</div></div>
        <div class="spec-item"><div class="spec-value">22<span class="spec-unit">"</span></div><div class="spec-label">Rear Diameter</div></div>
        <div class="spec-item"><div class="spec-value">7.2<span class="spec-unit">kg</span></div><div class="spec-label">Per Corner Weight</div></div>
        <div class="spec-item"><div class="spec-value">CF<span class="spec-unit">+Al</span></div><div class="spec-label">Material Composite</div></div>
        <div class="spec-item"><div class="spec-value">305<span class="spec-unit">mm</span></div><div class="spec-label">Rear Tyre Width</div></div>
        <div class="spec-item"><div class="spec-value">420<span class="spec-unit">mm</span></div><div class="spec-label">Carbon Brake Disc</div></div>
    </div>
</div>

<!-- ── OVERVIEW + WHEEL ANIMATION ───────────────────────────────────────── -->
<div class="overview-section">
    <div class="overview-inner overview-reversed">
        <!-- Spinning Wheel SVG Animation -->
        <!-- Awesome Spinning Wheel -->
        <div class="overview-anim" id="wheel-sim">
            <div class="anim-label">FORGED ALLOY · HIGH-SPEED TEST</div>
            <svg class="wheel-svg" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                <!-- Tyre Outer -->
                <circle cx="150" cy="150" r="140" fill="none" stroke="rgba(255,255,255,0.06)" stroke-width="18"/>
                <!-- Ceramic Brake Disc -->
                <circle cx="150" cy="150" r="95" fill="#151515" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
                <circle class="brake-disc-glow" cx="150" cy="150" r="95" fill="none" stroke="rgba(255,100,50,0.6)" stroke-width="12"/>
                
                <!-- Spinning Spokes Group -->
                <g class="wheel-spokes" transform-origin="150 150">
                    <path d="M 150 50 L 150 150 M 150 250 L 150 150 M 50 150 L 150 150 M 250 150 L 150 150" stroke="rgba(255,255,255,0.8)" stroke-width="6" stroke-linecap="round"/>
                    <path d="M 80 80 L 150 150 M 220 220 L 150 150 M 80 220 L 150 150 M 220 80 L 150 150" stroke="rgba(255,255,255,0.8)" stroke-width="6" stroke-linecap="round"/>
                    <!-- Rim Lip -->
                    <circle cx="150" cy="150" r="120" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="2"/>
                    <!-- Hub -->
                    <circle cx="150" cy="150" r="30" fill="#111" stroke="rgba(255,255,255,0.3)" stroke-width="2"/>
                    <circle cx="150" cy="150" r="6" fill="#50a0ff" class="hub-lock"/>
                </g>
                <!-- Fixed Brake Caliper -->
                <path d="M 50 170 Q 40 150 50 130 L 75 133 Q 65 150 75 167 Z" fill="rgba(80,160,255,0.7)"/>
            </svg>
            <div class="wheel-speed-label"><span class="wheel-kmh">0</span> km/h</div>
            <div class="anim-sublabel">CENTRE-LOCK · CARBON DISC · TPMS</div>
        </div>
        <div class="overview-text">
            <p class="eyebrow">FORGED PERFORMANCE</p>
            <h2 class="title">Where Rubber Meets Road</h2>
            <p class="text">Each wheel is forged from a single billet of aerospace-grade aluminium then wrapped in a carbon fibre rim shell, combining the impact resistance of metal with the weight savings of composite construction.</p>
            <p class="text">Custom-developed Pirelli P Zero Corsa tyres are designed exclusively for this vehicle in collaboration with Pirelli's motorsport division.</p>
        </div>
    </div>
</div>

<!-- ── FEATURES ──────────────────────────────────────────────────────────── -->
<div class="info-section" style="border-top:1px solid rgba(255,255,255,0.05)">
    <p class="eyebrow" style="text-align:center">KEY FEATURES</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Wheel Highlights</h2>
    <div class="features-grid">
        <div class="feature-item"><span class="feature-icon">🪽</span><h3>Monoblock Forged</h3><p class="text">Machined from a solid billet for maximum strength with minimum material waste.</p></div>
        <div class="feature-item"><span class="feature-icon">🏎️</span><h3>Centre-Lock Hub</h3><p class="text">Single titanium nut allows sub-90-second trackside wheel changes.</p></div>
        <div class="feature-item"><span class="feature-icon">❄️</span><h3>Brake Cooling Ducts</h3><p class="text">Integrated vanes channel airflow directly to carbon-ceramic discs under heavy braking.</p></div>
        <div class="feature-item"><span class="feature-icon">📡</span><h3>TPMS 2.0</h3><p class="text">Real-time tyre pressure and temperature sensors displayed on the centre console.</p></div>
        <div class="feature-item"><span class="feature-icon">⚙️</span><h3>Active Camber</h3><p class="text">Rear camber adjusts dynamically during high-speed cornering for maximum contact patch.</p></div>
        <div class="feature-item"><span class="feature-icon">🛡️</span><h3>Run-Flat Capable</h3><p class="text">Reinforced sidewall construction allows 50 miles at 50 mph after complete pressure loss.</p></div>
    </div>
</div>

<!-- ── PREMIUM GALLERY ────────────────────────────────────────────────── -->
<div class="info-section gallery-section">
    <p class="eyebrow" style="text-align:center">TECHNICAL EXHIBIT</p>
    <h2 class="title" style="text-align:center; margin-bottom:5vh">Forged Engineering</h2>
    <div class="gallery-masonry">
        <div class="gallery-card tall">
            <img src="img/wheels_hero.png" alt="Carbon Alloy Detail">
            <div class="card-overlay">
                <p class="eyebrow">CONSTRUCTION</p>
                <h4>Forged Monoblock</h4>
            </div>
        </div>
        <div class="gallery-card">
            <img src="img/engine_g1.png" alt="Brake System">
            <div class="card-overlay">
                <p class="eyebrow">BRAKING</p>
                <h4>Carbon Ceramics</h4>
            </div>
        </div>
        <div class="gallery-card">
            <img src="img/engine_g2.png" alt="Hub Detail">
            <div class="card-overlay">
                <p class="eyebrow">MECHANICS</p>
                <h4>Centre-Lock Hub</h4>
            </div>
        </div>
        <div class="gallery-card wide">
            <img src="img/performance_hero.png" alt="Tyre Tread">
            <div class="card-overlay">
                <p class="eyebrow">CONTACT</p>
                <h4>Pirelli P-Zero Corsa</h4>
            </div>
        </div>
    </div>
</div>


<script src="main.js?v=106"></script>
<script>
// ── Awesome Wheel Animation ───────────────────────────────────────────────────
(function(){
  const spokes = document.querySelector('.wheel-spokes');
  const kmhEl  = document.querySelector('.wheel-kmh');
  const glow   = document.querySelector('.brake-disc-glow');
  let loaded   = false;

  ScrollTrigger.create({
    trigger: '#wheel-sim',
    start: 'top 75%',
    onEnter: () => {
      if(loaded) return;
      loaded = true;

      // Realistic Spin Acceleration
      gsap.to(spokes, { rotation: 1080, duration: 3.5, ease: 'power2.inOut', transformOrigin: '150px 150px' });
      gsap.to({ val: 0 }, {
        val: 284, duration: 3.5, ease: 'power2.inOut',
        onUpdate: function() { kmhEl.textContent = Math.round(this.targets()[0].val); }
      });

      // Disc Heat (Glow) effect during simulated braking
      setTimeout(() => {
        gsap.to(glow, { opacity: 1, duration: 1.2, yoyo: true, repeat: 1, ease: 'power1.inOut' });
      }, 2500);

      // Continuous high-speed cruise
      setTimeout(() => {
        gsap.to(spokes, { rotation: '+=360', duration: 3, repeat: -1, ease: 'none', transformOrigin: '150px 150px' });
      }, 3600);
    }
  });
})();
</script>
</body>
</html>
