# Sticky Navigation Bar v2.2.7

First public release on GitHub. Free and open source (GPLv2 or later), by Solaris Studios.

Sticky section navigation for the WordPress block editor: the bar stays hidden over the hero, slides in once visitors scroll past it, and highlights the section being read. Anchors on the page are discovered automatically in Gutenberg — tick which ones to feature and name each one. No page builder, no custom HTML/CSS/JavaScript snippets.

## Highlights

- **Automatic anchor discovery** in the Gutenberg editor: spacers, headings, groups and ids inside Custom HTML blocks are listed in the block settings — tick and rename inline. Custom items (any CSS selector or heading text) can be added and reordered.
- **Zero-config auto mode**: numbered headings (`01 …`, `02 …`) and matching spacer anchors (`section-01`, …) are detected automatically.
- **Scroll-spy by section range**, with the active section shaded as a whole cell.
- **Two styles, per block**: Floating, or Full width directly below your sticky site header.
- **Call-to-action button** with per-block text/URL overrides.
- **Design options**: solid/translucent background, accent and text colours, corner radius, shadow strength, number visibility, appearance trigger, auto-load page slugs.
- Also available as a `[sticky_navigation_bar]` shortcode; on Elementor-built pages the bar can run in auto-detection mode.
- Mobile-friendly swipeable row, keyboard accessible, respects `prefers-reduced-motion`.
- No jQuery, no external requests, no tracking. Assets load only where the nav is used.

## Requirements

- WordPress 5.8 or later (tested up to 7.2)
- PHP 7.4 or later

## Installation

Download `sticky-navigation-bar-2.2.7.zip` below, then in wp-admin go to **Plugins → Add New → Upload Plugin**, upload the zip and activate. Add the **Sticky Navigation Bar** block to a page and tick your anchors in its settings panel — or set auto-load page slugs under **Settings → Sticky Navigation Bar**.

## Changes since 2.2.5

- Readme short description trimmed to 150 characters; header fields tidied for Plugin Check.

(For the full version history back to 1.0.0, see `sticky-navigation-bar/readme.txt` in the repository.)
