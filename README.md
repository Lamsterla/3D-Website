# Auto 3D — Ferrari-Inspired 3D Car Experience

An immersive, scroll-driven car showcase website inspired by Ferrari's web design language. The site uses an HTML5 Canvas image-sequence technique to simulate a smooth 3D rotation/reveal of the car as the user scrolls, combined with motion graphics, animated stats, and a gallery section.

## ✨ Features

- **Canvas-based 3D Scroll Effect** — A sequence of car images is rendered frame-by-frame on an HTML5 `<canvas>`, synced to scroll position, creating the illusion of a 3D rotating/animating vehicle without any actual 3D engine (no Three.js/WebGL).
- **Discover Slideshow Section** — Auto-rotating hero images with gradient text overlays.
- **Motion Graphics Sections** — Large kinetic typography (`PURE POWER`, `1000 HORSEPOWER`) with scroll-linked text animation.
- **Animated Stat Counters** — Horsepower, 0–100 km/h, and top speed counters that animate up to their target values.
- **Split Content Section** — Image + text layout describing the engineering story.
- **Masonry Gallery** — Grid showcase of detail shots (engine, wheels, aero).
- **Fixed Overlay Slideshow** — A pinned overlay panel that displays contextual captions (e.g. "Aerodynamics — Sculpted by Efficiency") as the user scrolls.
- **Newsletter Footer** — Simple email capture CTA with vehicle quick-links (Engine, Wheels, Aero).
- **AI-Generated Imagery** — All car frame sequences and detail images were generated using AI image tools rather than real photography/3D renders.

## 🛠️ Tech Stack

| Layer      | Technology |
|------------|-----------|
| Backend/Templating | PHP (`header.php` include for shared layout/nav) |
| Structure  | HTML5 |
| Styling    | CSS3 (gradient text, grid layouts, custom animations) |
| Interactivity | Vanilla JavaScript (`main.js`) — Canvas rendering, scroll listeners, counters, slideshow logic |
| Assets     | AI-generated image frame sequences (PNG) |

## 📁 Project Structure

```
├── header.php              # Shared header/navigation include
├── index.php                # Homepage (this file)
├── engine.php                # Engine detail page
├── wheels.php                 # Wheels detail page
├── aero.php                   # Aerodynamics detail page
├── main.js                    # Core JS: canvas sequence, scroll effects, counters
├── img/
│   ├── discover_hero.png
│   ├── engine_hero.png
│   ├── tech_hero.png
│   ├── engine_g1.png
│   ├── engine_g2.png
│   ├── wheels_hero.png
│   ├── aero_hero.png
│   └── ...                    # Additional frame sequence images
└── css/
    └── style.css              # (or equivalent stylesheet)
```

> Note: Update this structure section to match your actual file/folder layout if it differs.

## 🎬 How the Canvas 3D Scroll Effect Works

1. A sequence of pre-rendered/AI-generated car images (frames) is preloaded into memory.
2. As the user scrolls through `#sequence-container`, the scroll progress (0–100%) is mapped to a frame index in the sequence.
3. `main.js` draws the corresponding frame onto `#sequence-canvas` on each scroll/animation tick, creating a smooth "video-like" 3D rotation effect purely through image swapping — no WebGL or 3D libraries required.
4. Additional sections (`motion-section`, `stats-section`, `split-section`) layer scroll-triggered animations on top for a cinematic feel.

## 🚀 Getting Started

### Prerequisites
- A local server with PHP support (e.g. XAMPP, MAMP, WAMP, or `php -S`)

### Run Locally
```bash
# From the project root
php -S localhost:8000
```
Then open `http://localhost:8000/index.php` in your browser.

## 🎨 Image Assets

All hero, background, and detail images in the `img/` directory were generated using AI image-generation tools to simulate a photorealistic concept car, rather than using real photography or manually built 3D models.

## 📄 License

This project is for personal/portfolio/educational use. Ferrari branding and design language are referenced purely as creative inspiration — no official affiliation with Ferrari.

## 🙌 Credits

- Design & Development: *Your Name*
- Inspiration: Ferrari official website
- Imagery: AI-generated
