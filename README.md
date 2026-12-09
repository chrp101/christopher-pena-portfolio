# Christopher Pena — Dynamic Modern Hi-Tech Website & WordPress Theme

Dynamic, scroll-reactive personal engineering website and ready-to-import **WordPress Theme** for **Christopher Pena**, showcasing [Quality of Life Hospice NV](https://qualityoflifehospicenv.com/) and connecting directly with [LinkedIn (`pena-christopher`)](https://www.linkedin.com/in/pena-christopher/) and [GitHub (`@chrp101`)](https://github.com/chrp101).

## Key Features

- **Scroll-Driven 3D Portfolio Stage**: Smooth perspective-tilting browser frame highlighting **Quality of Life Hospice NV** (`https://qualityoflifehospicenv.com/`) with interactive case-study inspection tabs (*Impact*, *Architecture*, *Care UX*) and filterable project cards.
- **Interactive Neural-Mesh Hero Canvas**: GPU-accelerated particle constellation responsive to cursor movement, paired with a 3D tilt Holographic Architect HUD card and typewriter role indicator.
- **Live Scroll Telemetry**: Fixed top laser scroll-progress bar, live scroll depth percentage HUD (`DEPTH // 00%–100%`), section scroll-spy navigation, staggered scroll reveals, animated metric counters, and a scroll-filling fiber-optic experience timeline.
- **Interactive Bio Terminal & Dark/Light HUD Mode**: Switchable CLI profile tabs (`whoami`, `stack`, `endpoints`) and persistent Dark Cyber / Light Glass theme switcher.
- **1-Click Installable WordPress Theme**: Native WordPress theme (`wp-theme/christopher-pena/` & `dist/christopher-pena-wp-theme.zip`) with **WordPress Live Customizer** controls (`Appearance → Customize → Christopher Pena Portfolio Settings`) to edit bio, LinkedIn/GitHub URLs, portfolio details, and experience timeline entries directly in WP Admin.

---

## Repository Structure

```text
christopher-pena-portfolio/
├── index.html                           # Standalone preview & GitHub Pages entry point
├── assets/                              # Shared CSS, JS, and portfolio imagery
│   ├── css/main.css
│   ├── js/main.js
│   └── images/
│       ├── favicon.svg
│       └── qol-hospice-preview.png
├── wp-theme/
│   └── christopher-pena/                # Native WordPress Theme source
│       ├── style.css
│       ├── functions.php                # Asset enqueues, Customizer & AJAX contact form
│       ├── header.php
│       ├── footer.php
│       ├── front-page.php
│       ├── index.php
│       ├── page.php
│       ├── single.php
│       ├── screenshot.png               # 1200x900 WP Theme preview thumbnail
│       └── template-parts/
│           └── front-showcase.php
├── dist/
│   └── christopher-pena-wp-theme.zip    # Ready-to-upload WordPress Theme ZIP
└── scripts/
    └── package-theme.ps1                # Syncs assets & builds POSIX-safe WP Theme ZIP
```

---

## Importing into WordPress

1. Log in to your WordPress Admin Dashboard (`/wp-admin`).
2. Navigate to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose [`dist/christopher-pena-wp-theme.zip`](dist/christopher-pena-wp-theme.zip) and click **Install Now**.
4. Click **Activate** — your homepage immediately renders the full dynamic hi-tech portfolio!
5. To customize any LinkedIn career entry, headline, role list, or link without touching code, open **Appearance → Customize → Christopher Pena Portfolio Settings**.

## Rebuilding the WordPress Theme ZIP

After editing `assets/` or `wp-theme/christopher-pena/`, run:

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\package-theme.ps1
```
