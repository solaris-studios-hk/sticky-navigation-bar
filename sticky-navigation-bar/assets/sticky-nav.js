/**
 * Sticky Section Nav (Microsoft-style floating bar)
 *
 * Two modes:
 *  - Manual (editor-defined): the block passes an items list
 *    [{label, anchor}, …]. Each anchor may be an element id
 *    ("section-01" or "#section-01"), a name, any CSS selector (".my-section"),
 *    or the exact text of a heading on the page.
 *  - Auto (zero-config): links are built from numbered H2 headings
 *    ("01 …", "02 …"), preferring matching spacer anchors
 *    (section-01, section-02, …) as section start points when present.
 *
 * Behaviour: hidden over the hero, slides in after it, scroll-spy
 * highlight by section range, sits below any sticky site header
 * and the WordPress admin bar.
 */
(function () {
	'use strict';

	var nav = document.getElementById('sticky-navigation-bar');
	if (!nav || nav.dataset.snbInit) {
		return;
	}
	nav.dataset.snbInit = '1';

	function slugify(text) {
		return text
			.toLowerCase()
			.replace(/[^a-z0-9]+/g, '-')
			.replace(/^-+|-+$/g, '');
	}

	/**
	 * Resolve an editor-supplied anchor to an element.
	 * Accepts: "#id", "id", ".class", any selector, a name
	 * attribute, or heading text.
	 */
	function resolveAnchor(anchor) {
		if (!anchor) {
			return null;
		}
		anchor = String(anchor).trim();

		// Plain id, with or without "#".
		var id = anchor.replace(/^#/, '');
		if (/^[A-Za-z][\w-]*$/.test(id)) {
			var byId = document.getElementById(id);
			if (byId) {
				return byId;
			}
			var byName = document.querySelector('[name="' + id + '"]');
			if (byName) {
				return byName;
			}
		}

		// CSS selector.
		try {
			var bySelector = document.querySelector(anchor);
			if (bySelector) {
				return bySelector;
			}
		} catch (e) {
			/* Not a selector; fall through to heading text. */
		}

		// Heading text (exact, then contains).
		var headings = document.querySelectorAll('h1, h2, h3, h4');
		var i;
		for (i = 0; i < headings.length; i++) {
			if (headings[i].textContent.trim() === anchor) {
				return headings[i];
			}
		}
		for (i = 0; i < headings.length; i++) {
			if (headings[i].textContent.trim().indexOf(anchor) !== -1) {
				return headings[i];
			}
		}
		return null;
	}

	/* ---------------------------------------------------------------
	 * 1. Determine the sections.
	 * ------------------------------------------------------------- */
	var sections = []; // {label, target}
	var manualItems = null;
	try {
		manualItems = nav.dataset.items
			? JSON.parse(nav.dataset.items)
			: null;
	} catch (e) {
		manualItems = null;
	}

	if (manualItems && manualItems.length) {
		manualItems.forEach(function (item) {
			if (!item || !item.label || !item.anchor) {
				return;
			}
			var target = resolveAnchor(item.anchor);
			if (target) {
				sections.push({ label: item.label, target: target });
			}
		});
	} else {
		// Auto mode: numbered H2 headings, spacer anchors preferred.
		var headingPattern = /^\s*(0[1-9])\s+(.+?)\s*$/;
		Array.prototype.forEach.call(
			document.querySelectorAll('h2'),
			function (heading) {
				var match = heading.textContent.match(headingPattern);
				if (!match) {
					return;
				}
				var number = match[1];
				var plain = String(parseInt(number, 10));
				var prefixes = ['section', 'sec', 'part', 'chapter', 's'];
				var target = null;
				for (var p = 0; p < prefixes.length && !target; p++) {
					target =
						document.getElementById(prefixes[p] + '-' + number) ||
						document.getElementById(prefixes[p] + number) ||
						document.getElementById(prefixes[p] + '-' + plain) ||
						document.getElementById(prefixes[p] + plain);
				}
				target = target || heading;
				sections.push({
					label: match[2],
					number: number,
					target: target
				});
			}
		);
	}

	if (sections.length < 2) {
		return;
	}

	// Sections must be in page order for range tracking.
	sections.sort(function (a, b) {
		var pos = a.target.compareDocumentPosition(b.target);
		if (pos & Node.DOCUMENT_POSITION_FOLLOWING) {
			return -1;
		}
		if (pos & Node.DOCUMENT_POSITION_PRECEDING) {
			return 1;
		}
		return 0;
	});

	/* ---------------------------------------------------------------
	 * 2. Build the links.
	 * ------------------------------------------------------------- */
	var list = document.createElement('ul');
	list.className = 'sticky-navigation-bar__list';

	var links = sections.map(function (section, index) {
		var number =
			section.number ||
			('0' + (index + 1)).slice(-2);

		if (!section.target.id) {
			section.target.id =
				'sticky-nav-' + number + '-' + slugify(section.label);
		}
		section.target.classList.add('sticky-navigation-bar__target');

		var item = document.createElement('li');
		var link = document.createElement('a');
		link.className = 'sticky-navigation-bar__link';
		link.href = '#' + section.target.id;

		if (nav.dataset.showNumbers !== '0') {
			var num = document.createElement('span');
			num.className = 'sticky-navigation-bar__number';
			num.textContent = number;
			link.appendChild(num);
		}

		var text = document.createElement('span');
		text.className = 'sticky-navigation-bar__label';
		text.textContent = section.label;
		link.appendChild(text);

		item.appendChild(link);
		list.appendChild(item);

		return { target: section.target, link: link };
	});

	var inner = nav.querySelector('.sticky-navigation-bar__inner') || nav;
	var cta = inner.querySelector('.sticky-navigation-bar__cta');
	if (cta) {
		inner.insertBefore(list, cta);
	} else {
		inner.appendChild(list);
	}
	nav.hidden = false;

	/* ---------------------------------------------------------------
	 * 3. Offset below admin bar + any sticky/fixed site header.
	 * ------------------------------------------------------------- */
	var topOffset = 0;
	function measureTopOffset() {
		var offset = 0;
		var adminBar = document.getElementById('wpadminbar');
		if (adminBar) {
			offset += adminBar.offsetHeight;
		}
		Array.prototype.forEach.call(
			document.querySelectorAll(
				'header, .site-header, #masthead, .elementor-location-header'
			),
			function (el) {
				var style = window.getComputedStyle(el);
				if (
					(style.position === 'fixed' ||
						style.position === 'sticky') &&
					el.getBoundingClientRect().top <= offset + 1
				) {
					offset = Math.max(
						offset,
						Math.round(el.getBoundingClientRect().bottom)
					);
				}
			}
		);
		nav.style.setProperty('--snb-nav-top', offset + 'px');
		var clearance = offset + nav.offsetHeight + 16;
		links.forEach(function (entry) {
			entry.target.style.scrollMarginTop = clearance + 'px';
		});
		return offset;
	}

	/* ---------------------------------------------------------------
	 * 4. Show after the hero (or after 400px, per settings).
	 * ------------------------------------------------------------- */
	function findHero() {
		var marked = document.querySelector('[data-sticky-nav-hero]');
		if (marked) {
			return marked;
		}
		var firstTop =
			links[0].target.getBoundingClientRect().top + window.scrollY;
		var candidates = document.querySelectorAll(
			'.hero, .hero-banner, .page-hero, [class*="hero-banner"], ' +
				'main .elementor-top-section, main > section, main > div'
		);
		for (var i = 0; i < candidates.length; i++) {
			var rect = candidates[i].getBoundingClientRect();
			if (
				rect.top + window.scrollY < 400 &&
				rect.height >= 200 &&
				rect.bottom + window.scrollY < firstTop
			) {
				return candidates[i];
			}
		}
		return null;
	}

	var hero = nav.dataset.trigger === 'scroll400' ? null : findHero();
	var heroBottom = hero
		? hero.getBoundingClientRect().bottom + window.scrollY
		: nav.dataset.trigger === 'scroll400'
			? 400
			: Math.round(window.innerHeight * 0.75);

	var visible = false;
	function updateVisibility() {
		var shouldShow = window.scrollY + topOffset > heroBottom - 8;
		if (shouldShow !== visible) {
			visible = shouldShow;
			nav.classList.toggle('is-visible', visible);
			nav.setAttribute('aria-hidden', visible ? 'false' : 'true');
			Array.prototype.forEach.call(
				nav.querySelectorAll('a'),
				function (a) {
					a.tabIndex = visible ? 0 : -1;
				}
			);
		}
	}

	/* ---------------------------------------------------------------
	 * 5. Scroll-spy by section range.
	 * ------------------------------------------------------------- */
	var activeLink = null;
	function setActive(link) {
		if (link === activeLink) {
			return;
		}
		if (activeLink) {
			activeLink.classList.remove('is-active');
			activeLink.removeAttribute('aria-current');
		}
		activeLink = link;
		if (activeLink) {
			activeLink.classList.add('is-active');
			activeLink.setAttribute('aria-current', 'true');
			if (visible) {
				activeLink.scrollIntoView({
					block: 'nearest',
					inline: 'nearest',
					behavior: 'smooth'
				});
			}
		}
	}

	function updateActive() {
		var probe =
			window.scrollY +
			topOffset +
			nav.offsetHeight +
			window.innerHeight * 0.3;
		var current = null;
		links.forEach(function (entry) {
			var top =
				entry.target.getBoundingClientRect().top + window.scrollY;
			if (top <= probe) {
				current = entry;
			}
		});
		if (
			window.scrollY + window.innerHeight >=
			document.documentElement.scrollHeight - 2
		) {
			current = links[links.length - 1];
		}
		setActive(current ? current.link : null);
	}

	function refreshMetrics() {
		topOffset = measureTopOffset();
		if (hero) {
			heroBottom =
				hero.getBoundingClientRect().bottom + window.scrollY;
		}
		updateVisibility();
		updateActive();
	}

	var ticking = false;
	window.addEventListener(
		'scroll',
		function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(function () {
					updateVisibility();
					updateActive();
					ticking = false;
				});
			}
		},
		{ passive: true }
	);
	window.addEventListener('resize', refreshMetrics);

	/* ---------------------------------------------------------------
	 * 6. Smooth-scroll fallback for older browsers.
	 * ------------------------------------------------------------- */
	var reduceMotion = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;
	if (
		!reduceMotion &&
		!('scrollBehavior' in document.documentElement.style)
	) {
		links.forEach(function (entry) {
			entry.link.addEventListener('click', function (event) {
				event.preventDefault();
				entry.target.scrollIntoView({ behavior: 'smooth' });
				history.replaceState(null, '', entry.link.hash);
			});
		});
	}

	refreshMetrics();
})();
