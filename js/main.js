/**
 * main.js
 * Image Sequence Scroll Animation using Canvas and GSAP ScrollTrigger
 */

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

const canvas = document.getElementById("sequence-canvas");
const context = canvas.getContext("2d");

// Set canvas dimensions
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

// Configuration for frames
const frameCount = 176;
const currentFrame = index => (
  `ezgif-5b91088a17aa5693-jpg/ezgif-frame-${(index + 1).toString().padStart(3, '0')}.jpg`
);

const images = [];
const imageSeq = {
  frame: 0
};

// Preload all images
for (let i = 0; i < frameCount; i++) {
  const img = new Image();
  img.src = currentFrame(i);
  images.push(img);
}

// Function to draw image and replicate 'object-fit: cover' behavior
function drawToCanvas(img) {
  const hRatio = canvas.width / img.width;
  const vRatio = canvas.height / img.height;
  const ratio = Math.max(hRatio, vRatio); // Max for cover, Min for contain

  const centerShift_x = (canvas.width - img.width * ratio) / 2;
  const centerShift_y = (canvas.height - img.height * ratio) / 2;

  context.clearRect(0, 0, canvas.width, canvas.height);
  context.drawImage(
    img,
    0, 0, img.width, img.height,
    centerShift_x, centerShift_y, img.width * ratio, img.height * ratio
  );
}

// Render function called on update
function renderImage() {
  if (!images[imageSeq.frame]) return;
  const img = images[imageSeq.frame];

  if (img.complete) {
    drawToCanvas(img);
  } else {
    img.onload = () => drawToCanvas(img);
  }
}

// Draw initial frame once loaded
images[0].onload = renderImage;

// GSAP ScrollTrigger Sequence
gsap.to(imageSeq, {
  frame: frameCount - 1,
  snap: "frame",
  ease: "none",
  scrollTrigger: {
    trigger: "#sequence-container",
    start: "top top", // When the top of the container hits the top of the viewport
    end: "+=400%",    // Pin for 4x the viewport height
    scrub: 0.5,       // Smooth scrubbing effect
    pin: true         // Pin the canvas in place while scrolling
  },
  onUpdate: renderImage
});

// Update normal GSAP animations for sections appearing after the canvas
gsap.from(".section.right-align .glass-panel", {
  opacity: 0,
  y: 50,
  duration: 1,
  scrollTrigger: {
    trigger: ".section.right-align",
    start: "top 80%",
  }
});

gsap.from(".section.left-align .glass-panel", {
  opacity: 0,
  y: 50,
  duration: 1,
  scrollTrigger: {
    trigger: ".section.left-align",
    start: "top 80%",
  }
});

gsap.from(".section.outline .glass-panel", {
  opacity: 0,
  scale: 0.9,
  duration: 1,
  scrollTrigger: {
    trigger: ".section.outline",
    start: "top 80%",
  }
});

// Handle window resizing
window.addEventListener("resize", () => {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
  renderImage();
});
