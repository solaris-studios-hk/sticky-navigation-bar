# Sticky Navigation Bar

![Sticky Navigation Bar](docs/banner-1544x500.png)

**Sticky section navigation for the WordPress block editor** — a floating bar that stays hidden over the hero, slides in once visitors scroll past it, and highlights the section being read. Anchors on the page are discovered automatically in Gutenberg: tick which ones to feature and name each one. No page builder, no custom HTML/CSS/JavaScript snippets.

By **Solaris Studios**. Free and open source (GPLv2 or later).

![The floating bar on a long page, with the current section shaded and a call-to-action button](docs/screenshot-1.png)

## Why

Page builders such as Elementor already offer sticky sections and widgets. If you build with the Gutenberg (block) editor, though, a section navigation bar that appears after the hero, tracks the section being read, and knows your page anchors usually means hand-written snippets. Sticky Navigation Bar closes that gap natively in the block editor.

## Features

- **Hidden over the hero** — slides in as a floating rounded bar once visitors scroll past it.
- **Automatic anchor discovery in Gutenberg** — the block settings list every HTML anchor on the page (spacers, headings, groups, ids inside Custom HTML blocks). Tick which to feature and rename each one inline. Custom items (any CSS selector or heading text) can also be added and reordered.
- **Zero-config auto mode** — leave the list empty and numbered headings (`01 …`, `02 …`) are detected automatically, preferring matching spacer anchors (`section-01`, `section-02`, …) as section start points.
- **Scroll-spy by section range** — the highlight stays correct through long sections and switches when the next section begins; the active section is shaded as a whole cell.
- **Two styles, per block** — Floating, or Full width directly below your sticky site header (or inherit the site-wide setting).
- **Call-to-action button** pinned to the right (e.g. "Back to top"), with per-block text/URL overrides.
- **Design options** under Settings → Sticky Navigation Bar: floating or full-width, solid or translucent background, accent and text colours, corner radius, shadow strength, number visibility, appearance trigger, and which page slugs auto-load the bar.
- **Mobile-friendly** single swipeable row, keyboard accessible, respects `prefers-reduced-motion`, sits below sticky site headers and the admin bar.
- **Lightweight and private** — no jQuery, no external requests, no tracking. Assets load only where the nav is used.

## Requirements

- WordPress 5.8 or later (tested up to 7.2)
- PHP 7.4 or later

## Installation

1. Download the latest `sticky-navigation-bar-x.y.z.zip` from the [Releases](../../releases) page of this repository.
2. In wp-admin, go to **Plugins → Add New → Upload Plugin**, upload the zip, then activate.
3. In the Gutenberg editor, add the **Sticky Navigation Bar** block to a page (typically just after the hero), then tick and name the featured anchors in its settings panel.
4. Alternatively, set auto-load page slugs under **Settings → Sticky Navigation Bar** and the bar appears on those pages automatically.

> Tip: give each section spacer or heading an HTML anchor (Block → Advanced → HTML anchor), then reference it in the block as `#your-anchor`. The block settings panel discovers these anchors for you, so in most cases you only need to tick and name them.

## Usage

### Block (recommended)

Insert the **Sticky Navigation Bar** block in the Gutenberg editor. In the settings panel:

- **Anchors on this page** — every HTML anchor found in the editor, ready to tick. Tick an anchor and give it the label you want shown in the bar. The list updates live as anchors are added.
- **Custom items** — add your own label + anchor entries (element id with or without `#`, a `name` attribute, any CSS selector, or the text of a heading) and reorder them.
- **Display** — style (Floating / Full width below sticky header / inherit site setting), show or hide numbers, and call-to-action text and link.

![Anchors on this page: every HTML anchor found in the editor, ready to tick](docs/screenshot-3.png)

![Tick an anchor and name it for the navigation bar](docs/screenshot-4.png)

### Auto-load pages

Under **Settings → Sticky Navigation Bar**, list the page slugs that should get the bar automatically. Those pages run in auto-detection mode (numbered headings and matching spacer anchors), so no block is needed.

### Shortcode

```
[sticky_navigation_bar]
```

Renders the same bar in auto mode, for use outside the block editor.

### Design settings

![Design options under Settings → Sticky Navigation Bar](docs/screenshot-7.png)

Site-wide defaults live under **Settings → Sticky Navigation Bar**: style, background (solid/translucent), accent and text colours, corner radius (0–40px), shadow strength, number visibility, appearance trigger, auto-load slugs, and the default call-to-action. Individual blocks can override style, numbers and CTA.

## FAQ

### Do I need to add the block to every page?

No. Pages listed under Settings → Sticky Navigation Bar → auto-load slugs get the bar automatically (auto-detection mode). The block is for editor-defined anchors or other pages.

### What anchor formats are supported?

Element id with or without `#`, a `name` attribute, any CSS selector, or the text of a heading.

### I use Elementor. Is this plugin for me?

It is designed for the Gutenberg (block) editor, where anchor discovery and per-block settings live. Elementor already provides sticky sections and widgets, so you may not need it. The front-end bar itself is builder-agnostic, though: on Elementor-built pages it can still run in auto-detection mode via Settings → Sticky Navigation Bar → auto-load slugs, or via the `[sticky_navigation_bar]` shortcode.

### Can I add more than one Sticky Navigation Bar on a page?

One bar per page is rendered, however it is added (block, shortcode, or auto-load), so duplicates never stack up.

### Can I use it without the block editor?

Yes — the `[sticky_navigation_bar]` shortcode renders the same bar in auto mode, and auto-load slugs need no block at all.

### Is it really free?

Yes. Sticky Navigation Bar is free and open source under the GPLv2 or later, with no premium version and no upsells. It was built for a real site using free and open-source resources, and it is released back to the community in the same spirit.

### How do I update?

Download the newer zip from the Releases page and upload it via Plugins → Add New → Upload Plugin; WordPress will offer to replace the existing version, and your settings are kept. (A WordPress.org listing is also in the works; once approved, updates will be available through the usual plugin update screen as well.)

### Does it track visitors or call home?

No. There are no external requests and no tracking. The plugin stores one settings option (your design choices) in the database; deactivating removes the bar, and deleting the plugin removes the option.

## Screenshots

1. The floating bar on a long page, with the current section shaded and a call-to-action button. (`docs/screenshot-1.png`)
2. The Sticky Navigation Bar block in the Gutenberg editor, sitting between the hero and the first section spacer. (`docs/screenshot-2.png`)
3. Anchors on this page: every HTML anchor found in the editor, ready to tick. (`docs/screenshot-3.png`)
4. Tick an anchor and name it for the navigation bar. (`docs/screenshot-4.png`)
5. Display settings in the block panel: floating or full-width style, numbers, and call-to-action. (`docs/screenshot-5.png`)
6. Giving a section spacer an HTML anchor in Gutenberg — the bar discovers it automatically. (`docs/screenshot-6.png`)
7. Design options under Settings → Sticky Navigation Bar. (`docs/screenshot-7.png`)

## Changelog

See the [Releases](../../releases) page, or `sticky-navigation-bar/readme.txt` for the full version history.

## License

GPLv2 or later — see [LICENSE](LICENSE).

## Credits

Made by **Solaris Studios**.
