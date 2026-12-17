# Mount Carmel School — Christmas Wishes (Pure PHP)

A mobile-first, animated Christmas & New Year greeting website built in pure modular **PHP**, **Bootstrap 5**, **GSAP 3 + ScrollTrigger**, and **HTML5 Canvas** using strictly the 4-colour festive palette (**Christmas Red**, **Christmas Green**, **Black**, **White**).

## Quick Customisation
All school branding, messages, community cards, gift boxes, gallery photos, and background music live in a single file:

- `config/school.php`

To swap assets without touching any HTML/PHP layout:
1. Replace `assets/images/school/logo.png` with your school logo.
2. Replace images in `assets/images/school/` or update the paths in `config/school.php`.
3. Replace `assets/audio/christmas-wishes-melody.mp3` (Public Domain Christmas carol medley included by default).

## Running Locally with PHP
```bash
php -S localhost:8000
```
Then open `http://localhost:8000` in your browser (or deploy directly to any PHP hosting / cPanel / Apache / Nginx server).

## Publish a Live Shareable Link on GitHub Pages
Because GitHub Pages only serves static HTML/CSS/JS (it does not execute `.php` directly), this repository includes [.github/workflows/deploy-pages.yml](.github/workflows/deploy-pages.yml). Every push to `main` automatically runs PHP in GitHub Actions, renders `index.php` into `_site/index.html`, and publishes your live website URL:

1. Push the project to a GitHub repository on the `main` branch.
2. In your GitHub repository, open **Settings → Pages**.
3. Under **Build and deployment → Source**, select **GitHub Actions**.
4. Wait ~30 seconds for the **Deploy Christmas Wishes to GitHub Pages** workflow to finish, then share your live link: `https://<your-username>.github.io/<your-repo-name>/`.

## Structure
- `index.php` — Main PHP entry point
- `config/school.php` — Central school configuration & escaping helpers
- `includes/` — Modular PHP partials (`head`, `snow-canvas`, `header-lights`, `hero`, `greeting`, `gifts`, `gallery`, `wishes`, `footer`, `audio-player`, `scripts`)
- `assets/css/style.css` — Strict 4-colour stylesheet & Bootstrap overrides
- `assets/js/` — Delta-time Canvas snow (`snow.js`), autoplay-compliant music fade player (`music.js`), and GSAP choreography (`main.js`)
