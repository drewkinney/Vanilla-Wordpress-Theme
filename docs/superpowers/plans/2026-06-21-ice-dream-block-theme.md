# Ice Dream by NXTWRKS — Block Theme Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build `ice-dream/` FSE block theme with 24 flavor style variations alongside the existing classic Vanilla theme (untouched).

**Architecture:** Pure WordPress 6.2+ FSE block theme. `theme.json` holds Vanilla (default) tokens. Each flavor overrides 4 color tokens via `styles/*.json`. Bootstrap 5.3.3 loaded via CDN. No build step.

**Tech Stack:** WordPress 6.2+, Block Editor (Gutenberg), `theme.json` v2, Bootstrap 5.3.3 CDN, PHP 8.0+, system fonts

## Global Constraints

- Text domain: `ice-dream`
- Pattern category slug: `ice-dream`
- Bootstrap version: `5.3.3` (exact — jsDelivr CDN)
- WP minimum: `6.2` — `wp:pattern` block reference used in 6.3+, so templates use inline markup
- GPL v2 license
- Classic theme at repo root: untouched — zero modifications
- New theme lives entirely in `ice-dream/` directory
- All copy is placeholder "Northgate Digital" demo copy — end-users replace via Site Editor
- Services layout: numbered rows (matching v2 design), not card grid

---

## Phase Map

| Phase | File | Covers |
|---|---|---|
| **P1** | [p1-foundation.md](2026-06-21-ice-dream-p1-foundation.md) | Scaffold, `theme.json`, 24 style variations |
| **P2** | [p2-parts.md](2026-06-21-ice-dream-p2-parts.md) | `parts/header.html`, `parts/footer.html` |
| **P3** | [p3-patterns.md](2026-06-21-ice-dream-p3-patterns.md) | All 9 patterns (`hero` through `cta`) |
| **P4** | [p4-templates.md](2026-06-21-ice-dream-p4-templates.md) | All 7 templates (`front-page` through `404`) |

Execute phases in order. Each phase produces independently testable output.

## File Architecture (complete)

```
ice-dream/
├── style.css
├── functions.php
├── theme.json
├── styles/
│   ├── chocolate.json          ← Free
│   ├── strawberry.json         ← Free
│   ├── cookies-and-cream.json  ← Pro
│   ├── mint-chip.json          ← Pro
│   ├── cookie-dough.json       ← Pro
│   ├── rocky-road.json         ← Pro
│   ├── butter-pecan.json       ← Pro
│   ├── mango.json              ← Pro
│   ├── pistachio.json          ← Pro
│   ├── lemon.json              ← Agency
│   ├── matcha.json             ← Agency
│   ├── salted-caramel.json     ← Agency
│   ├── dulce-de-leche.json     ← Agency
│   ├── neapolitan.json         ← Agency
│   ├── black-cherry.json       ← Agency
│   ├── birthday-cake.json      ← Agency
│   ├── coffee.json             ← Agency
│   ├── peach.json              ← Agency
│   ├── coconut.json            ← Agency
│   ├── blueberry.json          ← Agency
│   ├── lavender.json           ← Agency
│   ├── peanut-butter.json      ← Agency
│   ├── rum-raisin.json         ← Agency
│   └── banana.json             ← Agency
├── templates/
│   ├── front-page.html
│   ├── home.html
│   ├── single.html
│   ├── page.html
│   ├── page-2-col-right.html
│   ├── page-2-col-left.html
│   └── 404.html
├── parts/
│   ├── header.html
│   └── footer.html
└── patterns/
    ├── hero.php
    ├── client-strip.php
    ├── stats.php
    ├── about.php
    ├── services.php
    ├── featured-posts.php
    ├── gallery.php
    ├── sponsors.php
    └── cta.php
```
