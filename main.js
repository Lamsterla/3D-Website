/**
 * main.js
 * Image Sequence Scroll Animation using Canvas and GSAP ScrollTrigger
 */

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

// ─── CANVAS SEQUENCE (Home page only) ────────────────────────────────────────
const canvas = document.getElementById("sequence-canvas");
if (canvas) {
  const context = canvas.getContext("2d");
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  const frameCount = 184;
  const currentFrame = index => (
    `gadi/ezgif-frame-${(index + 1).toString().padStart(3, '0')}.jpg`
  );

  const images = [];
  const imageSeq = { frame: 0 };

  for (let i = 0; i < frameCount; i++) {
    const img = new Image();
    img.src = currentFrame(i);
    images.push(img);
  }

  function drawToCanvas(img) {
    const hRatio = canvas.width / img.width;
    const vRatio = canvas.height / img.height;
    const ratio = Math.max(hRatio, vRatio);
    const centerShift_x = (canvas.width - img.width * ratio) / 2;
    const centerShift_y = (canvas.height - img.height * ratio) / 2;
    context.clearRect(0, 0, canvas.width, canvas.height);
    context.drawImage(img, 0, 0, img.width, img.height,
      centerShift_x, centerShift_y, img.width * ratio, img.height * ratio);
  }

  function renderImage() {
    if (!images[imageSeq.frame]) return;
    const img = images[imageSeq.frame];
    if (img.complete) { drawToCanvas(img); }
    else { img.onload = () => drawToCanvas(img); }
  }

  images[0].onload = renderImage;

  gsap.to(imageSeq, {
    frame: frameCount - 1,
    snap: "frame",
    ease: "none",
    scrollTrigger: {
      trigger: "#sequence-container",
      start: "top top",
      end: "+=400%",
      scrub: 0.5,
      pin: true
    },
    onUpdate: renderImage
  });

  window.addEventListener("resize", () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    renderImage();
  });
}

// ─── HERO TEXT BLOCK (Sub-pages) ─────────────────────────────────────────────
const heroBlock = document.querySelector('.hero-text-block');
if (heroBlock) {
  const heroEyebrow = heroBlock.querySelector('.eyebrow');
  const heroHeadline = heroBlock.querySelector('.hero-headline');
  const heroSub = heroBlock.querySelector('.hero-sub');
  const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
  if (heroEyebrow) tl.from(heroEyebrow, { opacity: 0, y: 20, duration: 0.8 });
  if (heroHeadline) tl.from(heroHeadline, { opacity: 0, y: 40, duration: 1 }, '-=0.4');
  if (heroSub) tl.from(heroSub, { opacity: 0, y: 20, duration: 0.9 }, '-=0.5');
}

// ─── PHOTO BG SCALE-IN (Hero banner entrance) ─────────────────────────────────
const heroBg = document.querySelector('.photo-section .photo-bg');
if (heroBg) {
  gsap.from(heroBg, { scale: 1.08, duration: 1.6, ease: 'power2.out' });
}

// ─── OVERVIEW SECTION ─────────────────────────────────────────────────────────
const overviewInner = document.querySelector('.overview-inner');
if (overviewInner) {
  gsap.from(overviewInner.querySelectorAll('.overview-text .eyebrow, .overview-text h2, .overview-text p'), {
    scrollTrigger: { trigger: '.overview-section', start: 'top 70%' },
    opacity: 0, y: 40, duration: 1, stagger: 0.18, ease: 'power2.out'
  });
  gsap.from(overviewInner.querySelector('.overview-image'), {
    scrollTrigger: { trigger: '.overview-section', start: 'top 70%' },
    opacity: 0, scale: 0.94, duration: 1.3, ease: 'power2.out'
  });
}

// ─── PAGE SECTION TITLES (eyebrow + h2 inside info-sections) ─────────────────
document.querySelectorAll('.info-section').forEach(section => {
  const eyebrow = section.querySelector('.eyebrow');
  const title = section.querySelector('.title');
  if (eyebrow || title) {
    gsap.from([eyebrow, title].filter(Boolean), {
      scrollTrigger: { trigger: section, start: 'top 80%' },
      opacity: 0, y: 30, duration: 1, stagger: 0.15, ease: 'power2.out'
    });
  }
});

// Animate Photo Cards
const cards = document.querySelectorAll('.photo-overlay-card');
if (cards.length > 0) {
  cards.forEach(card => {
    gsap.from(card, {
      scrollTrigger: {
        trigger: card.closest('.photo-section') || card,
        start: "top 70%"
      },
      opacity: 0,
      y: 50,
      duration: 1.5,
      delay: 0.2,
      ease: "power2.out"
    });
  });
}

// Parallax for Photo Backgrounds
const photoBgs = document.querySelectorAll('.photo-bg');
if (photoBgs.length > 0) {
  photoBgs.forEach(bg => {
    gsap.to(bg, {
      scrollTrigger: {
        trigger: bg.closest('.photo-section'),
        start: "top bottom",
        scrub: true
      },
      y: 50,
      ease: "none"
    });
  });
}

// ─── SLIDESHOW ───────────────────────────────────────────────────────────────
const slides = document.querySelectorAll('.slideshow-container .slide');
if (slides.length > 0) {
  let current = 0;
  setInterval(() => {
    slides[current].classList.remove('active');
    current = (current + 1) % slides.length;
    slides[current].classList.add('active');
  }, 4000);
}

// ─── HORIZONTAL MARQUEE (huge scrolling text) ────────────────────────────────
const leftTexts = document.querySelectorAll('.scroll-text-left');
leftTexts.forEach(el => {
  gsap.fromTo(el,
    { x: '5%' },
    {
      x: '-5%',
      ease: 'none',
      scrollTrigger: {
        trigger: el.closest('.motion-section'),
        start: 'top bottom',
        end: 'bottom top',
        scrub: 1
      }
    }
  );
});

const rightTexts = document.querySelectorAll('.scroll-text-right');
rightTexts.forEach(el => {
  gsap.fromTo(el,
    { x: '-5%' },
    {
      x: '5%',
      ease: 'none',
      scrollTrigger: {
        trigger: el.closest('.motion-section'),
        start: 'top bottom',
        end: 'bottom top',
        scrub: 1
      }
    }
  );
});

// ─── TECH CARDS STAGGER ──────────────────────────────────────────────────────
const techCards = document.querySelectorAll('.tech-card.fly-up');
if (techCards.length > 0) {
  gsap.from(techCards, {
    scrollTrigger: {
      trigger: '#home-tech',
      start: 'top 70%'
    },
    opacity: 0,
    y: 80,
    duration: 1.2,
    stagger: 0.2,
    ease: 'power3.out'
  });
}

// ─── MOTION TITLE SPLIT ──────────────────────────────────────────────────────
const motionTitle = document.querySelector('.motion-title');
if (motionTitle) {
  gsap.from(motionTitle, {
    scrollTrigger: {
      trigger: '#home-tech',
      start: 'top 80%'
    },
    opacity: 0,
    scale: 0.85,
    duration: 1.2,
    ease: 'expo.out'
  });
}

// ─── MOTION DESC FADE ────────────────────────────────────────────────────────
const motionDescs = document.querySelectorAll('.motion-desc');
motionDescs.forEach(desc => {
  gsap.from(desc, {
    scrollTrigger: {
      trigger: desc.closest('.motion-section'),
      start: 'top 60%'
    },
    opacity: 0,
    y: 40,
    duration: 1.4,
    ease: 'power2.out'
  });
});

// ─── SPEC ITEMS STAGGER ──────────────────────────────────────────────────────
const specItems = document.querySelectorAll('.spec-item');
if (specItems.length > 0) {
  gsap.from(specItems, {
    scrollTrigger: {
      trigger: '.specs-grid',
      start: 'top 80%'
    },
    opacity: 0,
    y: 40,
    duration: 1,
    stagger: 0.15,
    ease: 'power2.out'
  });
}

// ─── FEATURE ITEMS STAGGER ───────────────────────────────────────────────────
const featureItems = document.querySelectorAll('.feature-item');
if (featureItems.length > 0) {
  gsap.from(featureItems, {
    scrollTrigger: {
      trigger: '.features-grid',
      start: 'top 80%'
    },
    opacity: 0,
    x: -40,
    duration: 1,
    stagger: 0.15,
    ease: 'power2.out'
  });
}

// ─── OVERVIEW TEXT ───────────────────────────────────────────────────────────
const overviewTexts = document.querySelectorAll('.overview-text p');
if (overviewTexts.length > 0) {
  gsap.from(overviewTexts, {
    scrollTrigger: {
      trigger: '.overview-section',
      start: 'top 75%'
    },
    opacity: 0,
    y: 30,
    duration: 1,
    stagger: 0.2,
    ease: 'power2.out'
  });
}

// ─── GALLERY ITEMS ───────────────────────────────────────────────────────────
const galleryItems = document.querySelectorAll('.gallery-item, .gallery-card');
if (galleryItems.length > 0) {
  gsap.from(galleryItems, {
    scrollTrigger: {
      trigger: '.gallery-section',
      start: 'top 85%'
    },
    opacity: 0,
    y: 40,
    scale: 0.95,
    duration: 1,
    stagger: 0.15,
    ease: 'power2.out'
  });
}

// ─── PERFORMANCE STATS COUNTERS ─────────────────────────────────────────────
const statValues = document.querySelectorAll('.stat-value');
statValues.forEach(stat => {
  const target = parseFloat(stat.getAttribute('data-target'));
  const isDecimal = target % 1 !== 0;

  gsap.to(stat, {
    scrollTrigger: {
      trigger: stat,
      start: "top 85%",
    },
    duration: 2,
    innerText: target,
    snap: { innerText: isDecimal ? 0.1 : 1 },
    ease: "power2.out",
    onUpdate: function () {
      if (isDecimal) {
        stat.innerText = parseFloat(stat.innerText).toFixed(1);
      }
    }
  });
});

// ─── REVEAL ANIMATIONS FOR NEW SECTIONS ───────────────────────────────────────
const revealSections = document.querySelectorAll('.split-section, .main-footer');
revealSections.forEach(section => {
  gsap.from(section, {
    scrollTrigger: {
      trigger: section,
      start: "top 85%",
    },
    opacity: 0,
    y: 50,
    duration: 1.2,
    ease: "power3.out"
  });
});

// ─── UTILS ──────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  // Refresh ScrollTrigger after DOM is fully ready
  ScrollTrigger.refresh();
});

window.addEventListener('load', () => {
  // Final refresh after all images/assets are loaded
  ScrollTrigger.refresh();
});

// ─── NAV LINK HIGHLIGHT & MOBILE MENU ───────────────────────────────────────
const currentPath = window.location.pathname.split("/").pop() || "index.php";
const menuToggle = document.getElementById('mobileMenuToggle');
const navLinks = document.querySelector('.nav-links');

document.querySelectorAll('.nav-link').forEach(link => {
  if (link.getAttribute('href') === currentPath) {
    link.classList.add('active');
  }

  // Mobile Menu Behavior
  if (menuToggle && navLinks) {
    link.addEventListener('click', () => {
      menuToggle.classList.remove('active');
      navLinks.classList.remove('active');
      document.body.style.overflow = '';
    });
  }
});

if (menuToggle && navLinks) {
  menuToggle.addEventListener('click', () => {
    const isActive = menuToggle.classList.toggle('active');
    navLinks.classList.toggle('active');
    document.body.style.overflow = isActive ? 'hidden' : '';
    // Refresh scrolltrigger when menu opens/closes to adjust positions
    setTimeout(() => ScrollTrigger.refresh(), 400);
  });
}
