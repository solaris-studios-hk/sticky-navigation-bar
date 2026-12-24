=== Sticky Navigation Bar ===
Contributors: solarisstudios
Tags: block editor, sticky navigation, anchor navigation, scrollspy, table of contents
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.2.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sticky section navigation for the block editor: appears after the hero, highlights the section being read, with anchor auto-discovery and a CTA.

== Description ==

Page builders such as Elementor already offer sticky sections and widgets. If you build with the Gutenberg (block) editor, though, a section navigation bar that appears after the hero, tracks the section being read, and knows your page anchors usually means custom HTML, CSS and JavaScript snippets.

Sticky Navigation Bar closes that gap natively in the block editor:

* **Hidden over the hero**, slides in as a floating rounded bar once visitors scroll past it.
* **Anchors are discovered automatically in Gutenberg**: the block settings list every HTML anchor on the page — tick which to feature and name each one. Custom items (any CSS selector or heading text) can also be added and reordered.
* **Or zero-config auto mode**: leave the list empty and numbered headings (`01 …`, `02 …`) are detected automatically, preferring matching spacer anchors (`section-01`, `section-02`, …) as section start points.
* **Scroll-spy by section range**: the highlight stays correct through long sections and switches when the next section begins.
* **CTA button** pinned to the right (e.g. "Back to home"), with per-block text/URL overrides.
* **Design options** under Settings → Sticky Navigation Bar: floating or full-width, solid or translucent background, accent and text colours, corner radius, shadow strength, number visibility, appearance trigger, and which page slugs auto-load the bar.
* Mobile-friendly single swipeable row, keyboard accessible, respects `prefers-reduced-motion`, sits below sticky site headers and the admin bar.
* No jQuery, no external requests, no tracking. Assets load only where the nav is used.

== Installation ==

1. Upload the plugin zip via Plugins → Add New → Upload Plugin, then activate.
2. In the Gutenberg editor, add the **Sticky Navigation Bar** block to a page, then tick and name the featured anchors in its settings panel. Alternatively, set auto-load page slugs under Settings → Sticky Navigation Bar.
3. Tip: give each section spacer or heading an HTML anchor (Block → Advanced → HTML anchor), then reference it in the block as `#your-anchor`.

== Frequently Asked Questions ==

= Do I need to add the block to every page? =
No. Pages listed under Settings → Sticky Navigation Bar → auto-load slugs get the bar automatically (auto-detection mode). The block is for editor-defined anchors or other pages.

= What anchor formats are supported? =
Element id with or without `#`, a `name` attribute, any CSS selector, or the text of a heading.

= I use Elementor. Is this plugin for me? =
It is designed for the Gutenberg (block) editor, where anchor discovery and per-block settings live. Elementor already provides sticky sections and widgets, so you may not need it. The front-end bar itself is builder-agnostic, though: on Elementor-built pages it can still run in auto-detection mode via Settings → Sticky Navigation Bar → auto-load slugs, or via the `[sticky_navigation_bar]` shortcode.

= Can I add more than one Sticky Navigation Bar on a page? =
One bar per page is rendered, however it is added (block, shortcode, or auto-load), so duplicates never stack up.

= Can I use it without the block editor? =
Yes — the `[sticky_navigation_bar]` shortcode renders the same bar in auto mode, and auto-load slugs need no block at all.

== Screenshots ==

1. The floating bar on a long page, with the current section shaded and a call-to-action button.
2. The Sticky Navigation Bar block in the Gutenberg editor, sitting between the hero and the first section spacer.
3. Anchors on this page: every HTML anchor found in the editor, ready to tick.
4. Tick an anchor and name it for the navigation bar.
5. Display settings in the block panel: floating or full-width style, numbers, and call-to-action.
6. Giving a section spacer an HTML anchor in Gutenberg — the bar discovers it automatically.
7. Design options under Settings → Sticky Navigation Bar.

== Changelog ==

= 2.2.7 =
* Fix: nav items now reset theme li margins/padding, so the last item no longer sits lower than the rest on themes with global list styles (e.g. Astra).

= 2.2.6 =
* Readme short description trimmed to 150 characters; header fields tidied for Plugin Check.

= 2.2.5 =
* Tested up to WordPress 7.2.

= 2.2.4 =
* Plugin name updated for WordPress.org trademark compliance.

= 2.2.3 =
* Internal cleanup for the first public release; auto mode now recognises generic section anchors (section-01, sec-01, part-01, …).

= 2.2.2 =
* Fixed a mixed-language label in the shadow options.

= 2.2.1 =
* Gutenberg-first positioning in the description, tags and FAQ, including guidance for Elementor users.

= 2.2.0 =
* Per-block style choice in the editor: Floating, or Full width directly below the sticky site header (or inherit the site setting).

= 2.1.1 =
* Developer credit updated to Solaris Studios.

= 2.1.0 =
* Block settings auto-discover all HTML anchors on the page: tick to feature, rename inline. List updates live as anchors are added.
* New plugin/block icon (SVG + WordPress.org icon sizes).
* Cleaner editor placeholder: icon, name, and settings guidance only.

= 2.0.0 =
* Renamed to Sticky Navigation Bar for general use; settings, block and shortcode migrated automatically from earlier versions.
* Active section is now shaded as a whole cell instead of underlined.
* Link underlines from themes are suppressed inside the bar.
* English settings UI; generic defaults (no site-specific page or CTA).

= 1.3.0 =
* Editor-defined featured anchors in the block settings (label + anchor, reorderable).
* Configurable auto-load page slugs.
* Per-block number/CTA overrides.

= 1.2.2 =
* Settings accessible to editors; entry points in Plugins list and admin bar.

= 1.2.0 =
* Spacer-anchor support and section-range scroll-spy; radius and shadow options.

= 1.1.0 =
* Microsoft-style floating design, CTA button, design settings page.

= 1.0.0 =
* Initial release.
