# McKenzie Valley Tree Service — WordPress Build

A WordPress brochure site for a fictional Oregon arborist. Portfolio piece in the Helo3301/portfolio collection — built to demonstrate custom Gutenberg block-theme development and a committed visual direction without paid page builders, plugins, or generic templates.

## The Brand (Fictional)

**McKenzie Valley Tree Service** — family-owned arborist serving the McKenzie Valley, Springfield, Eugene, and surrounding communities. ISA-certified. 24/7 storm response. Owner: Matt Sorensen.

## The Aesthetic — Muddy Boots Specimen

Near-monochrome forest-green palette with a single oxblood accent. Paper-grain texture under every section. Lowercase Roboto Slab at editorial sizes. A unified hand-printed photo treatment (desaturated, warm shadows, fine grain, fade-to-paper edge) applied to every image so the site reads as a single body of work — assembled by someone who actually does the work, not a marketing team.

The full design blueprint lives at `~/specs/mckenzie-valley-tree/SPEC.md` (private). Mockup iteration history lives in the same folder (`V1.png` through `V3-*.png` plus the `V*-REVIEW.md` files).

## Stack

- WordPress 6.7 (Apache image)
- MariaDB 11
- Custom Gutenberg block theme (Full Site Editing) at `theme/mckenzie-specimen/`
- Docker Compose for local dev — single command to start
- No Tailwind, SCSS, PostCSS, Elementor, Divi, or Bricks. `theme.json` plus plain CSS only.

## Local Dev

Prereqs: Docker + Docker Compose.

```bash
# 1. Copy the env template
cp .env.example .env

# 2. (Optional) change WP_PORT in .env if 8001 is taken
#    Default: 8001

# 3. Bring it up
docker compose up -d

# 4. Wait ~30s for healthchecks, then open
open http://localhost:8001
```

The first load brings you to the WordPress install screen. Site title: `McKenzie Valley Tree Service`. Activate the **Mckenzie Specimen** theme from Appearance → Themes.

The theme directory is bind-mounted, so editing files in `theme/mckenzie-specimen/` reflects live in the running container — no rebuild needed.

## Tear Down

```bash
docker compose down            # stop, keep data
docker compose down -v         # stop + delete db + wp_data volumes
```

## Repo Layout

```
.
├── docker-compose.yml          # WP + MariaDB
├── .env.example                # Local env template
├── .gitignore                  # Standard WP gitignore + project additions
├── theme/
│   └── mckenzie-specimen/      # The custom block theme (the actual work)
│       ├── style.css           # Theme header
│       ├── theme.json          # Settings + global styles
│       └── templates/
│           └── index.html      # Required fallback template
└── README.md                   # This file
```

## Build Sequence

WP-1 through WP-7 per the spec:

1. **WP-1 — Repo + Docker scaffolding** *(this commit)*
2. WP-2 — Block theme skeleton + design tokens (`theme.json` palette, type scale, spacing)
3. WP-3 — Photography treatment system (custom block style "Specimen")
4. WP-4 — Block pattern library (hero, services-band, specimen-numbered-item, oxblood emergency, footer)
5. WP-5 — Page templates + content (6 pages × full content, no Lorem)
6. WP-6 — Mobile responsive QA + WCAG AA accessibility
7. WP-7 — Portfolio packaging (8 hero screenshots + before.png + README polish)

## License

© Tim Allen / Hestia's Creations — all rights reserved. Licensing negotiable under commercial engagement.

Photography sourced from Unsplash; per-image credits documented in `theme/mckenzie-specimen/credits.txt` (added in WP-3).
