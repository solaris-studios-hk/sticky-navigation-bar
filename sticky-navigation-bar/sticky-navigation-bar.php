<?php
/**
 * Plugin Name:       Sticky Navigation Bar
 * Description:       For the Gutenberg (block) editor: a Microsoft-style sticky section navigation bar that appears after the hero banner, with scroll-spy highlight and a call-to-action button. The block auto-discovers the HTML anchors on your page — tick which to feature and name them, no page builder or HTML snippets needed.
 * Version:           2.2.7
 * Author:            Solaris Studios
 * License:           GPL-2.0-or-later
 * Text Domain:       sticky-navigation-bar
 * Requires at least: 5.8
 * Requires PHP:      7.4
 *
 * Notes for reviewers:
 * - One settings option in the database (design choices only).
 * - No external requests, no tracking, no user data.
 * - Assets load only on configured auto-load pages, or where the
 *   block / [sticky_navigation_bar] shortcode is used.
 * - Deactivating removes the bar; deleting also removes the option.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STICKY_NAVIGATION_BAR_VERSION', '2.2.7' );
define( 'STICKY_NAVIGATION_BAR_OPTION', 'sticky_navigation_bar_options' );

/* ---------------------------------------------------------------------
 * Options
 * ------------------------------------------------------------------- */

function sticky_navigation_bar_defaults() {
	return array(
		'style'         => 'floating',   // floating | fullwidth
		'background'    => 'solid',      // solid | translucent
		'radius'        => 18,           // Corner radius in px (0–40).
		'shadow'        => 'medium',     // none | light | medium | strong
		'accent_color'  => '#0b4ea2',    // Highlight underline + CTA button.
		'text_color'    => '#1b2a6b',    // Section link text.
		'show_numbers'  => 1,            // Show the 01–05 numbers.
		'trigger'       => 'hero',       // hero | scroll400
		'cta_enabled'   => 1,
		'cta_text'      => 'Back to top',
		'cta_url'       => '#top',       // Empty = site home URL.
		'cta_on_mobile' => 1,
		'target_slugs'  => '',           // Auto-load on these page slugs.
	);
}

function sticky_navigation_bar_options() {
	$saved = get_option( STICKY_NAVIGATION_BAR_OPTION, null );
	if ( null === $saved ) {
		$saved = array();
	}
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( sticky_navigation_bar_defaults(), $saved );
}

function sticky_navigation_bar_sanitize( $input ) {
	$defaults = sticky_navigation_bar_defaults();
	$output   = array();

	$output['style']      = ( isset( $input['style'] ) && 'fullwidth' === $input['style'] ) ? 'fullwidth' : 'floating';
	$output['background'] = ( isset( $input['background'] ) && 'translucent' === $input['background'] ) ? 'translucent' : 'solid';
	$output['trigger']    = ( isset( $input['trigger'] ) && 'scroll400' === $input['trigger'] ) ? 'scroll400' : 'hero';
	$output['shadow']     = ( isset( $input['shadow'] ) && in_array( $input['shadow'], array( 'none', 'light', 'medium', 'strong' ), true ) )
		? $input['shadow'] : 'medium';
	$output['radius']     = isset( $input['radius'] )
		? max( 0, min( 40, absint( $input['radius'] ) ) )
		: $defaults['radius'];

	$accent = isset( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : null;
	$output['accent_color'] = $accent ? $accent : $defaults['accent_color'];

	$text = isset( $input['text_color'] ) ? sanitize_hex_color( $input['text_color'] ) : null;
	$output['text_color'] = $text ? $text : $defaults['text_color'];

	$output['show_numbers']  = empty( $input['show_numbers'] ) ? 0 : 1;
	$output['cta_enabled']   = empty( $input['cta_enabled'] ) ? 0 : 1;
	$output['cta_on_mobile'] = empty( $input['cta_on_mobile'] ) ? 0 : 1;

	$output['cta_text'] = isset( $input['cta_text'] )
		? sanitize_text_field( $input['cta_text'] )
		: $defaults['cta_text'];
	if ( '' === $output['cta_text'] ) {
		$output['cta_text'] = $defaults['cta_text'];
	}

	$output['cta_url'] = isset( $input['cta_url'] ) ? esc_url_raw( trim( $input['cta_url'] ) ) : '';

	$slugs = array();
	if ( isset( $input['target_slugs'] ) ) {
		foreach ( explode( ',', $input['target_slugs'] ) as $slug ) {
			$slug = sanitize_title( trim( $slug ) );
			if ( '' !== $slug ) {
				$slugs[] = $slug;
			}
		}
	}
	$output['target_slugs'] = implode( ',', array_unique( $slugs ) );

	return $output;
}

/* ---------------------------------------------------------------------
 * Settings page: Settings → Sticky Navigation Bar
 * ------------------------------------------------------------------- */

/**
 * Capability needed for the design options. Deliberately
 * edit_pages (editors and above), not manage_options, so the page
 * owner can adjust the design without full administrator rights.
 * All values are sanitised on save.
 */
function sticky_navigation_bar_capability() {
	return apply_filters( 'sticky_navigation_bar_capability', 'edit_pages' );
}

function sticky_navigation_bar_option_page_capability() {
	return sticky_navigation_bar_capability();
}
add_filter(
	'option_page_capability_sticky_navigation_bar',
	'sticky_navigation_bar_option_page_capability'
);

function sticky_navigation_bar_register_settings() {
	register_setting(
		'sticky_navigation_bar',
		STICKY_NAVIGATION_BAR_OPTION,
		array( 'sanitize_callback' => 'sticky_navigation_bar_sanitize' )
	);
}
add_action( 'admin_init', 'sticky_navigation_bar_register_settings' );

function sticky_navigation_bar_settings_menu() {
	add_options_page(
		__( 'Sticky Navigation Bar Settings', 'sticky-navigation-bar' ),
		__( 'Sticky Navigation Bar', 'sticky-navigation-bar' ),
		sticky_navigation_bar_capability(),
		'sticky-navigation-bar',
		'sticky_navigation_bar_settings_page'
	);
}
add_action( 'admin_menu', 'sticky_navigation_bar_settings_menu' );

function sticky_navigation_bar_admin_assets( $hook ) {
	if ( 'settings_page_sticky-navigation-bar' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_add_inline_script(
		'wp-color-picker',
		'jQuery(function($){ $(".snb-color-field").wpColorPicker(); });'
	);
}
add_action( 'admin_enqueue_scripts', 'sticky_navigation_bar_admin_assets' );

function sticky_navigation_bar_settings_page() {
	if ( ! current_user_can( sticky_navigation_bar_capability() ) ) {
		return;
	}
	$o    = sticky_navigation_bar_options();
	$name = STICKY_NAVIGATION_BAR_OPTION;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sticky Navigation Bar Settings', 'sticky-navigation-bar' ); ?></h1>
		<p class="description"><?php esc_html_e( 'by Solaris Studios', 'sticky-navigation-bar' ); ?></p>
		<p><?php esc_html_e( 'Floating navigation that appears after the hero banner. Define featured anchors in the block, or let numbered headings be detected automatically.', 'sticky-navigation-bar' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'sticky_navigation_bar' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Style', 'sticky-navigation-bar' ); ?></th>
					<td>
						<label>
							<input type="radio" name="<?php echo esc_attr( $name ); ?>[style]" value="floating" <?php checked( $o['style'], 'floating' ); ?>>
							<?php esc_html_e( 'Floating rounded (recommended)', 'sticky-navigation-bar' ); ?>
						</label><br>
						<label>
							<input type="radio" name="<?php echo esc_attr( $name ); ?>[style]" value="fullwidth" <?php checked( $o['style'], 'fullwidth' ); ?>>
							<?php esc_html_e( 'Full-width', 'sticky-navigation-bar' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Background', 'sticky-navigation-bar' ); ?></th>
					<td>
						<label>
							<input type="radio" name="<?php echo esc_attr( $name ); ?>[background]" value="solid" <?php checked( $o['background'], 'solid' ); ?>>
							<?php esc_html_e( 'Solid white', 'sticky-navigation-bar' ); ?>
						</label><br>
						<label>
							<input type="radio" name="<?php echo esc_attr( $name ); ?>[background]" value="translucent" <?php checked( $o['background'], 'translucent' ); ?>>
							<?php esc_html_e( 'Translucent with blur', 'sticky-navigation-bar' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="snb-radius"><?php esc_html_e( 'Corner radius (px)', 'sticky-navigation-bar' ); ?></label></th>
					<td>
						<input type="number" id="snb-radius" min="0" max="40" step="1"
							name="<?php echo esc_attr( $name ); ?>[radius]"
							value="<?php echo esc_attr( $o['radius'] ); ?>">
						<p class="description"><?php esc_html_e( '0 = square, 18 = default, 40 = near-pill. The CTA button radius follows automatically.', 'sticky-navigation-bar' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Shadow', 'sticky-navigation-bar' ); ?></th>
					<td>
						<?php
						$shadow_labels = array(
							'none'   => __( 'None', 'sticky-navigation-bar' ),
							'light'  => __( 'Light', 'sticky-navigation-bar' ),
							'medium' => __( 'Medium (default)', 'sticky-navigation-bar' ),
							'strong' => __( 'Strong', 'sticky-navigation-bar' ),
						);
						foreach ( $shadow_labels as $value => $label ) :
							?>
							<label>
								<input type="radio" name="<?php echo esc_attr( $name ); ?>[shadow]"
									value="<?php echo esc_attr( $value ); ?>" <?php checked( $o['shadow'], $value ); ?>>
								<?php echo esc_html( $label ); ?>
							</label><br>
						<?php endforeach; ?>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="snb-accent"><?php esc_html_e( 'Accent colour (active shading + CTA button)', 'sticky-navigation-bar' ); ?></label></th>
					<td>
						<input type="text" id="snb-accent" class="snb-color-field"
							name="<?php echo esc_attr( $name ); ?>[accent_color]"
							value="<?php echo esc_attr( $o['accent_color'] ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="snb-text"><?php esc_html_e( 'Link text colour', 'sticky-navigation-bar' ); ?></label></th>
					<td>
						<input type="text" id="snb-text" class="snb-color-field"
							name="<?php echo esc_attr( $name ); ?>[text_color]"
							value="<?php echo esc_attr( $o['text_color'] ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Show numbers', 'sticky-navigation-bar' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[show_numbers]" value="1" <?php checked( $o['show_numbers'], 1 ); ?>>
							<?php esc_html_e( 'Show 01, 02, … before each section', 'sticky-navigation-bar' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Appears', 'sticky-navigation-bar' ); ?></th>
					<td>
						<label>
							<input type="radio" name="<?php echo esc_attr( $name ); ?>[trigger]" value="hero" <?php checked( $o['trigger'], 'hero' ); ?>>
							<?php esc_html_e( 'After scrolling past the hero banner (recommended)', 'sticky-navigation-bar' ); ?>
						</label><br>
						<label>
							<input type="radio" name="<?php echo esc_attr( $name ); ?>[trigger]" value="scroll400" <?php checked( $o['trigger'], 'scroll400' ); ?>>
							<?php esc_html_e( 'After scrolling 400px', 'sticky-navigation-bar' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="snb-slugs"><?php esc_html_e( 'Auto-load pages (slugs)', 'sticky-navigation-bar' ); ?></label></th>
					<td>
						<input type="text" id="snb-slugs" class="regular-text"
							name="<?php echo esc_attr( $name ); ?>[target_slugs]"
							value="<?php echo esc_attr( $o['target_slugs'] ); ?>"
							placeholder="e.g. guide, handbook">
						<p class="description"><?php esc_html_e( 'Comma-separated page slugs that get the bar automatically (auto-detection mode), without inserting the block. Leave empty for block/shortcode use only.', 'sticky-navigation-bar' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'CTA button (right side)', 'sticky-navigation-bar' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[cta_enabled]" value="1" <?php checked( $o['cta_enabled'], 1 ); ?>>
							<?php esc_html_e( 'Show CTA button', 'sticky-navigation-bar' ); ?>
						</label><br><br>
						<label>
							<?php esc_html_e( 'Button text:', 'sticky-navigation-bar' ); ?>
							<input type="text" class="regular-text"
								name="<?php echo esc_attr( $name ); ?>[cta_text]"
								value="<?php echo esc_attr( $o['cta_text'] ); ?>">
						</label><br><br>
						<label>
							<?php esc_html_e( 'Button URL:', 'sticky-navigation-bar' ); ?>
							<input type="url" class="regular-text"
								name="<?php echo esc_attr( $name ); ?>[cta_url]"
								value="<?php echo esc_attr( $o['cta_url'] ); ?>"
								placeholder="<?php echo esc_attr( home_url( '/' ) ); ?>">
						</label>
						<p class="description"><?php esc_html_e( 'Leave empty for the site home URL. Use #top for back-to-top.', 'sticky-navigation-bar' ); ?></p>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[cta_on_mobile]" value="1" <?php checked( $o['cta_on_mobile'], 1 ); ?>>
							<?php esc_html_e( 'Also show CTA on mobile (compact)', 'sticky-navigation-bar' ); ?>
						</label>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * "Settings" link next to Deactivate on the Plugins screen.
 */
function sticky_navigation_bar_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=sticky-navigation-bar' );
	array_unshift(
		$links,
		'<a href="' . esc_url( $url ) . '">'
			. esc_html__( 'Settings', 'sticky-navigation-bar' ) . '</a>'
	);
	return $links;
}
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	'sticky_navigation_bar_action_links'
);

/**
 * Admin-bar shortcut, so the settings are one click away from
 * both wp-admin and the front end while logged in.
 */
function sticky_navigation_bar_admin_bar( $wp_admin_bar ) {
	if ( ! current_user_can( sticky_navigation_bar_capability() ) ) {
		return;
	}
	$wp_admin_bar->add_node(
		array(
			'id'    => 'sticky-navigation-bar',
			'title' => __( 'Sticky Navigation Bar', 'sticky-navigation-bar' ),
			'href'  => admin_url( 'options-general.php?page=sticky-navigation-bar' ),
		)
	);
}
add_action( 'admin_bar_menu', 'sticky_navigation_bar_admin_bar', 90 );

/* ---------------------------------------------------------------------
 * Front end
 * ------------------------------------------------------------------- */

/**
 * Whether the sticky nav should load on the current request.
 * Pages listed in Settings → Sticky Navigation Bar → auto-load slugs.
 * Override with the `sticky_navigation_bar_enabled` filter.
 */
function sticky_navigation_bar_is_target_page() {
	$o       = sticky_navigation_bar_options();
	$slugs   = array_filter( array_map( 'trim', explode( ',', $o['target_slugs'] ) ) );
	$enabled = ! empty( $slugs ) && is_page( $slugs );
	return (bool) apply_filters( 'sticky_navigation_bar_enabled', $enabled );
}

function sticky_navigation_bar_register_assets() {
	$base = plugin_dir_url( __FILE__ );

	wp_register_style(
		'sticky-navigation-bar',
		$base . 'assets/sticky-nav.css',
		array(),
		STICKY_NAVIGATION_BAR_VERSION
	);

	wp_register_script(
		'sticky-navigation-bar',
		$base . 'assets/sticky-nav.js',
		array(), // Vanilla JS, no jQuery dependency.
		STICKY_NAVIGATION_BAR_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sticky_navigation_bar_register_assets' );

function sticky_navigation_bar_enqueue() {
	if ( ! sticky_navigation_bar_is_target_page() ) {
		return;
	}
	sticky_navigation_bar_enqueue_assets();
}
add_action( 'wp_enqueue_scripts', 'sticky_navigation_bar_enqueue', 20 );

function sticky_navigation_bar_enqueue_assets() {
	wp_enqueue_style( 'sticky-navigation-bar' );
	wp_enqueue_script( 'sticky-navigation-bar' );

	$o = sticky_navigation_bar_options();
	wp_add_inline_style(
		'sticky-navigation-bar',
		sprintf(
			'.sticky-navigation-bar{--snb-accent:%s;--snb-text:%s;--snb-radius:%dpx;}',
			esc_attr( $o['accent_color'] ),
			esc_attr( $o['text_color'] ),
			absint( $o['radius'] )
		)
	);
}

/**
 * The nav shell. Section links are built by the script from the
 * page's "01 …" – "05 …" headings; the CTA is rendered here so its
 * text/URL come straight from the settings. Without JavaScript the
 * shell stays hidden and the page works exactly as before.
 */
function sticky_navigation_bar_shell( $overrides = array() ) {
	// Render at most once per request, however it was called
	// (auto-load slugs, shortcode, or editor block).
	static $rendered = false;
	if ( $rendered ) {
		return '';
	}
	$rendered = true;

	$o = sticky_navigation_bar_options();

	$style = ( ! empty( $overrides['style'] )
		&& in_array( $overrides['style'], array( 'floating', 'fullwidth' ), true ) )
		? $overrides['style']
		: $o['style'];
	$classes = array(
		'sticky-navigation-bar',
		'is-style-' . $style,
		'is-bg-' . $o['background'],
		'is-shadow-' . $o['shadow'],
	);
	if ( ! $o['cta_on_mobile'] ) {
		$classes[] = 'hide-cta-mobile';
	}

	$html  = '<nav id="sticky-navigation-bar" class="' . esc_attr( implode( ' ', $classes ) ) . '"';
	$html .= ' aria-label="' . esc_attr__( 'Page sections', 'sticky-navigation-bar' ) . '"';
	$show_numbers = isset( $overrides['showNumbers'] )
		? (bool) $overrides['showNumbers']
		: (bool) $o['show_numbers'];
	$html .= ' data-show-numbers="' . ( $show_numbers ? '1' : '0' ) . '"';
	if ( ! empty( $overrides['items'] ) && is_array( $overrides['items'] ) ) {
		$items = array();
		foreach ( $overrides['items'] as $item ) {
			if ( ! empty( $item['label'] ) && ! empty( $item['anchor'] ) ) {
				$items[] = array(
					'label'  => sanitize_text_field( $item['label'] ),
					'anchor' => sanitize_text_field( $item['anchor'] ),
				);
			}
		}
		if ( ! empty( $items ) ) {
			$html .= ' data-items="' . esc_attr( wp_json_encode( $items ) ) . '"';
		}
	}
	$html .= ' data-trigger="' . esc_attr( $o['trigger'] ) . '" hidden>';
	$html .= '<div class="sticky-navigation-bar__inner">';

	$cta_enabled = isset( $overrides['showCta'] )
		? (bool) $overrides['showCta']
		: (bool) $o['cta_enabled'];
	if ( $cta_enabled ) {
		$cta_text = ! empty( $overrides['ctaText'] )
			? sanitize_text_field( $overrides['ctaText'] )
			: $o['cta_text'];
		$cta_url  = ! empty( $overrides['ctaUrl'] )
			? esc_url_raw( $overrides['ctaUrl'] )
			: ( $o['cta_url'] ? $o['cta_url'] : home_url( '/' ) );
		$html    .= '<a class="sticky-navigation-bar__cta" tabindex="-1" href="'
			. esc_url( $cta_url ) . '">'
			. esc_html( $cta_text ) . '</a>';
	}

	$html .= '</div></nav>';
	return $html;
}

function sticky_navigation_bar_render_shell() {
	if ( ! sticky_navigation_bar_is_target_page() ) {
		return;
	}
	echo sticky_navigation_bar_shell(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in builder.
}
add_action( 'wp_footer', 'sticky_navigation_bar_render_shell' );

/**
 * Optional shortcode for another page (e.g. a staging copy with a
 * different slug): [sticky_navigation_bar]
 */
function sticky_navigation_bar_shortcode() {
	sticky_navigation_bar_enqueue_assets();
	return sticky_navigation_bar_shell();
}
add_shortcode( 'sticky_navigation_bar', 'sticky_navigation_bar_shortcode' );

/**
 * Editor block ("Sticky Navigation Bar" in the block inserter),
 * where editors define the featured anchors. Not required on
 * auto-load pages, where the bar appears automatically.
 */
function sticky_navigation_bar_register_block() {
	wp_register_script(
		'sticky-navigation-bar-block',
		plugin_dir_url( __FILE__ ) . 'assets/block.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-i18n' ),
		STICKY_NAVIGATION_BAR_VERSION,
		true
	);

	$block_args = array(
		'editor_script'   => 'sticky-navigation-bar-block',
			'render_callback' => 'sticky_navigation_bar_block_render',
			'attributes'      => array(
				'items'       => array(
					'type'    => 'array',
					'default' => array(),
					'items'   => array(
						'type'       => 'object',
						'properties' => array(
							'label'  => array( 'type' => 'string' ),
							'anchor' => array( 'type' => 'string' ),
						),
					),
				),
				'style'       => array(
					'type'    => 'string',
					'default' => '',
				),
				'showNumbers' => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'showCta'     => array(
					'type'    => 'boolean',
					'default' => true,
				),
				'ctaText'     => array(
					'type'    => 'string',
					'default' => '',
				),
				'ctaUrl'      => array(
					'type'    => 'string',
					'default' => '',
				),
			),
	);
	register_block_type( 'sticky-navigation-bar/nav', $block_args );
}
add_action( 'init', 'sticky_navigation_bar_register_block' );

function sticky_navigation_bar_block_render( $attributes ) {
	sticky_navigation_bar_enqueue_assets();
	return sticky_navigation_bar_shell( is_array( $attributes ) ? $attributes : array() );
}

/**
 * Clean up the single option when the plugin is deleted.
 */
function sticky_navigation_bar_uninstall() {
	delete_option( STICKY_NAVIGATION_BAR_OPTION );
}
register_uninstall_hook( __FILE__, 'sticky_navigation_bar_uninstall' );
