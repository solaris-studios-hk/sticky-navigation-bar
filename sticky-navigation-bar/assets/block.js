/**
 * Editor block: "Sticky Navigation Bar"
 * Settings panel auto-lists every HTML anchor on the page; editors
 * tick which to feature and name them. Custom items also supported.
 * Nothing ticked = auto mode (numbered headings).
 */
(function (blocks, element, blockEditor, components, data, i18n) {
	'use strict';
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var ToggleControl = components.ToggleControl;
	var CheckboxControl = components.CheckboxControl;
	var SelectControl = components.SelectControl;
	var Button = components.Button;

	function makeIcon(size) {
		return el('svg', { viewBox: '0 0 256 256', width: size, height: size },
			el('rect', { width: 256, height: 256, rx: 52, fill: '#0b6fa4' }),
			el('rect', { x: 24, y: 88, width: 208, height: 80, rx: 24, fill: '#fff' }),
			el('rect', { x: 38, y: 106, width: 52, height: 44, rx: 12, fill: '#d7e7f7' }),
			el('rect', { x: 50, y: 122, width: 28, height: 12, rx: 6, fill: '#0b4ea2' }),
			el('rect', { x: 102, y: 122, width: 26, height: 12, rx: 6, fill: '#1b2a6b' }),
			el('rect', { x: 138, y: 122, width: 26, height: 12, rx: 6, fill: '#1b2a6b' }),
			el('rect', { x: 174, y: 106, width: 44, height: 44, rx: 12, fill: '#0b4ea2' }),
			el('path', { d: 'M196 136v-16m0 0-8 8m8-8 8 8', stroke: '#fff', strokeWidth: 5, strokeLinecap: 'round', strokeLinejoin: 'round', fill: 'none' })
		);
	}

	function stripTags(html) {
		var div = document.createElement('div');
		div.innerHTML = html || '';
		return (div.textContent || '').replace(/\s+/g, ' ').trim();
	}
	function humanize(anchor) {
		return anchor.replace(/[-_]+/g, ' ')
			.replace(/([a-z])(\d)/gi, '$1 $2')
			.replace(/\b\w/g, function (c) { return c.toUpperCase(); }).trim();
	}
	function normalize(anchor) {
		return String(anchor || '').trim().replace(/^#/, '');
	}

	/* Collect every HTML anchor in the editor block tree:
	   block "anchor" attributes + ids in Custom HTML blocks. */
	function discoverAnchors(blockList, ownClientId) {
		var found = [], seen = {};
		function add(anchor, label) {
			if (!anchor || seen[anchor]) { return; }
			seen[anchor] = true;
			found.push({ anchor: anchor, suggestedLabel: label || humanize(anchor) });
		}
		function walk(list) {
			(list || []).forEach(function (block) {
				if (block.clientId !== ownClientId) {
					var attrs = block.attributes || {};
					if (attrs.anchor) {
						add(normalize(attrs.anchor),
							stripTags(attrs.content) || stripTags(attrs.text) || '');
					}
					if (block.name === 'core/html' && attrs.content) {
						var m, re = /\bid\s*=\s*["']([^"']+)["']/g;
						while ((m = re.exec(attrs.content))) { add(m[1], ''); }
					}
				}
				if (block.innerBlocks && block.innerBlocks.length) {
					walk(block.innerBlocks);
				}
			});
		}
		walk(blockList);
		return found;
	}

	var blockConfig = {
		title: __('Sticky Navigation Bar', 'sticky-navigation-bar'),
		description: __('Gutenberg sticky section navigation: appears after the hero banner. Select the featured anchors in the settings panel.', 'sticky-navigation-bar'),
		icon: makeIcon(24),
		category: 'widgets',
		keywords: ['sticky', 'navigation', 'anchor', 'sections'],
		supports: { html: false },
		attributes: {
			items: { type: 'array', default: [], items: { type: 'object', properties: {
				label: { type: 'string' }, anchor: { type: 'string' } } } },
			style: { type: 'string', default: '' },
			showNumbers: { type: 'boolean', default: true },
			showCta: { type: 'boolean', default: true },
			ctaText: { type: 'string', default: '' },
			ctaUrl: { type: 'string', default: '' }
		},

		edit: function (props) {
			var attrs = props.attributes;
			var items = attrs.items || [];
			var pageBlocks = data.useSelect(function (select) {
				return select('core/block-editor').getBlocks();
			}, []);
			var discovered = discoverAnchors(pageBlocks, props.clientId);
			var discoveredAnchors = discovered.map(function (d) { return d.anchor; });

			function setItems(next) { props.setAttributes({ items: next }); }
			function indexFor(anchor) {
				for (var i = 0; i < items.length; i++) {
					if (normalize(items[i].anchor) === anchor) { return i; }
				}
				return -1;
			}
			function toggle(entry, checked) {
				var index = indexFor(entry.anchor);
				if (checked && index === -1) {
					var next = items.concat([{ label: entry.suggestedLabel, anchor: '#' + entry.anchor }]);
					next.sort(function (a, b) {
						var ai = discoveredAnchors.indexOf(normalize(a.anchor));
						var bi = discoveredAnchors.indexOf(normalize(b.anchor));
						return (ai === -1 || bi === -1) ? 0 : ai - bi;
					});
					setItems(next);
				} else if (!checked && index !== -1) {
					setItems(items.filter(function (_, i) { return i !== index; }));
				}
			}
			function rename(entry, label) {
				var index = indexFor(entry.anchor);
				if (index === -1) { return; }
				var next = items.slice();
				next[index] = Object.assign({}, next[index], { label: label });
				setItems(next);
			}

			var manual = items.map(function (item, index) {
				return { item: item, index: index };
			}).filter(function (e) {
				return discoveredAnchors.indexOf(normalize(e.item.anchor)) === -1;
			});
			function updateManual(index, field, value) {
				var next = items.slice();
				next[index] = Object.assign({}, next[index]);
				next[index][field] = value;
				setItems(next);
			}
			function move(index, delta) {
				var target = index + delta;
				if (target < 0 || target >= items.length) { return; }
				var next = items.slice();
				var moved = next.splice(index, 1)[0];
				next.splice(target, 0, moved);
				setItems(next);
			}

			var card = function (extra) {
				return Object.assign({
					border: '1px solid #ddd', borderRadius: '8px',
					padding: '10px', marginBottom: '10px'
				}, extra || {});
			};

			var discoveredControls = discovered.length
				? discovered.map(function (entry) {
					var index = indexFor(entry.anchor);
					var checked = index !== -1;
					return el('div', { key: entry.anchor, style: card({ background: checked ? '#eef5fc' : '#fff' }) },
						el(CheckboxControl, {
							label: '#' + entry.anchor,
							checked: checked,
							onChange: function (v) { toggle(entry, v); }
						}),
						checked && el(TextControl, {
							label: __('Name in navigation bar', 'sticky-navigation-bar'),
							value: items[index].label || '',
							onChange: function (v) { rename(entry, v); }
						})
					);
				})
				: el('p', { style: { fontSize: '12px', color: '#666' } },
					__('No HTML anchors found on this page yet. Select a section spacer or heading, set Block → Advanced → HTML anchor, and it will appear here automatically.', 'sticky-navigation-bar'));

			var manualControls = manual.map(function (e) {
				var item = e.item, index = e.index;
				return el('div', { key: 'm' + index, style: card() },
					el(TextControl, { label: __('Label', 'sticky-navigation-bar'),
						value: item.label || '',
						onChange: function (v) { updateManual(index, 'label', v); } }),
					el(TextControl, { label: __('Anchor / selector', 'sticky-navigation-bar'),
						value: item.anchor || '', placeholder: '#section or .my-section',
						onChange: function (v) { updateManual(index, 'anchor', v); } }),
					el('div', { style: { display: 'flex', gap: '4px' } },
						el(Button, { size: 'small', disabled: index === 0,
							onClick: function () { move(index, -1); } }, '↑'),
						el(Button, { size: 'small', disabled: index === items.length - 1,
							onClick: function () { move(index, 1); } }, '↓'),
						el(Button, { size: 'small', isDestructive: true,
							onClick: function () {
								setItems(items.filter(function (_, i) { return i !== index; }));
							} }, __('Remove', 'sticky-navigation-bar'))
					)
				);
			});

			return el(Fragment, null,
				el(InspectorControls, null,
					el(PanelBody, { title: __('Anchors on this page', 'sticky-navigation-bar'), initialOpen: true },
						el('p', { style: { fontSize: '12px', color: '#666', marginTop: 0 } },
							__('Tick the anchors to feature in the navigation bar, and name each one. Nothing ticked = auto-detect numbered headings.', 'sticky-navigation-bar')),
						discoveredControls
					),
					el(PanelBody, { title: __('Custom items', 'sticky-navigation-bar'), initialOpen: false },
						manualControls,
						el(Button, { variant: 'secondary',
							onClick: function () { setItems(items.concat([{ label: '', anchor: '' }])); }
						}, __('+ Add custom item', 'sticky-navigation-bar'))
					),
					el(PanelBody, { title: __('Display', 'sticky-navigation-bar'), initialOpen: true },
						el(SelectControl, {
							label: __('Style', 'sticky-navigation-bar'),
							value: attrs.style || '',
							options: [
								{ label: __('Use site setting', 'sticky-navigation-bar'), value: '' },
								{ label: __('Floating', 'sticky-navigation-bar'), value: 'floating' },
								{ label: __('Full width (below sticky header)', 'sticky-navigation-bar'), value: 'fullwidth' }
							],
							help: __('Floating is a rounded bar with margins. Full width stretches edge to edge, directly below the sticky site header.', 'sticky-navigation-bar'),
							onChange: function (v) { props.setAttributes({ style: v }); }
						}),
						el(ToggleControl, { label: __('Show numbers (01, 02, …)', 'sticky-navigation-bar'),
							checked: attrs.showNumbers,
							onChange: function (v) { props.setAttributes({ showNumbers: v }); } }),
						el(ToggleControl, { label: __('Show CTA button', 'sticky-navigation-bar'),
							checked: attrs.showCta,
							onChange: function (v) { props.setAttributes({ showCta: v }); } }),
						attrs.showCta && el(TextControl, {
							label: __('CTA text (blank = site setting)', 'sticky-navigation-bar'),
							value: attrs.ctaText,
							onChange: function (v) { props.setAttributes({ ctaText: v }); } }),
						attrs.showCta && el(TextControl, {
							label: __('CTA URL (blank = site setting)', 'sticky-navigation-bar'),
							value: attrs.ctaUrl,
							onChange: function (v) { props.setAttributes({ ctaUrl: v }); } })
					)
				),
				/* Clean placeholder: icon, name, one-line guidance. */
				el('div', { style: {
						display: 'flex', alignItems: 'center', gap: '14px',
						border: '1px solid #d7e7f7', borderRadius: attrs.style === 'fullwidth' ? '2px' : '14px',
						padding: '16px 20px', background: '#f4f9fd', color: '#1b2a6b'
					} },
					el('span', { style: { display: 'inline-flex', flex: '0 0 auto' } }, makeIcon(44)),
					el('div', null,
						el('div', { style: { fontSize: '16px', fontWeight: 700, lineHeight: 1.3 } },
							__('Sticky Navigation Bar', 'sticky-navigation-bar')),
						el('div', { style: { fontSize: '13px', color: '#4a5a7a', marginTop: '2px' } },
							__('Edit the featured anchors and display settings in the block settings panel.', 'sticky-navigation-bar'))
					)
				)
			);
		},
		save: function () { return null; }
	};

	blocks.registerBlockType('sticky-navigation-bar/nav', blockConfig);
})(
	window.wp.blocks, window.wp.element, window.wp.blockEditor,
	window.wp.components, window.wp.data, window.wp.i18n
);
