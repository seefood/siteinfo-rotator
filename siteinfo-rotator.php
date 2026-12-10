<?php
/**
 * Plugin Name:       Siteinfo Rotator
 * Plugin URI:        https://github.com/seefood/wp-tagline-rotator
 * Description:       Shows a random site tagline on every page load, and optionally keeps rotating it. Vanilla JS, no jQuery. A rewrite of "jQuery Tagline Rotator" by Arvin Johansson Arbab.
 * Version:           3.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            seefood
 * Author URI:        https://github.com/seefood
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       siteinfo-rotator
 *
 * Based on "jQuery Tagline Rotator" 0.1.5 by Arvin Johansson Arbab (http://arvtard.com), GPL2.
 */

namespace Siteinfo_Rotator;

defined( 'ABSPATH' ) || exit;

const VERSION = '3.0';
const OPTION  = 'siteinfo_rotator';

/**
 * Settings, with a read-only fallback to the old jQuery Tagline Rotator options
 * so existing taglines carry over without a migration step.
 */
function settings(): array {
	$saved = get_option( OPTION, get_option( 'tagline_rotator' ) ); // Falls back to the pre-rename option.
	if ( ! is_array( $saved ) ) {
		$old   = get_option( 'jtr_taglines' );
		$saved = array(
			'taglines' => is_array( $old ) ? array_map( 'stripslashes', $old ) : array(),
			'delay'    => (int) get_option( 'jtr_delay', 10 ),
			'fade'     => (int) get_option( 'jtr_fadein', 300 ),
		);
	}
	return wp_parse_args( $saved, array( 'taglines' => array(), 'rotate' => true, 'delay' => 10, 'fade' => 300 ) );
}

/* ---------------------------------------------------------------- front end */

add_filter( 'bloginfo', __NAMESPACE__ . '\\wrap_tagline', 10, 2 );              // Classic themes: bloginfo( 'description' ).
add_filter( 'render_block_core/site-tagline', __NAMESPACE__ . '\\wrap_tagline_block' ); // Block themes: Site Tagline block.

/** A random tagline, fixed for the length of the request; null if none are configured. */
function pick_tagline(): ?string {
	static $picked = null;
	$taglines = settings()['taglines'];
	if ( ! $taglines ) {
		return null;
	}
	return $picked ??= esc_html( $taglines[ array_rand( $taglines ) ] );
}

function wrap_tagline( $output, $show ) {
	if ( 'description' !== $show || is_admin() || is_feed() || wp_is_json_request() || doing_action( 'wp_head' ) ) {
		return $output;
	}
	$tagline = pick_tagline();
	return null === $tagline ? $output : '<span class="siteinfo-rotator">' . $tagline . '</span>';
}

/** The block reads the tagline in raw mode, which skips the bloginfo filter, so swap its text here. */
function wrap_tagline_block( $html ) {
	$tagline = pick_tagline();
	if ( null === $tagline || is_admin() || is_feed() ) {
		return $html;
	}
	return preg_replace_callback(
		'#(<(p|h[1-6]|div)\b[^>]*>)(.*?)(</\2>)#s',
		fn( $m ) => $m[1] . '<span class="siteinfo-rotator">' . $tagline . '</span>' . $m[4],
		$html,
		1
	);
}

add_action( 'wp_enqueue_scripts', function () {
	$s = settings();
	if ( count( $s['taglines'] ) < 2 ) {
		return;
	}
	wp_enqueue_script(
		'siteinfo-rotator',
		plugins_url( 'assets/rotator.js', __FILE__ ),
		array(),
		VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	wp_add_inline_script(
		'siteinfo-rotator',
		'window.siteinfoRotator=' . wp_json_encode( array(
			'taglines' => array_values( $s['taglines'] ),
			'rotate'   => (bool) $s['rotate'],
			'delay'    => max( 1, (int) $s['delay'] ),
			'fade'     => max( 0, (int) $s['fade'] ),
		) ) . ';',
		'before'
	);
} );

/* -------------------------------------------------------------------- admin */

add_action( 'admin_menu', function () {
	add_options_page( __( 'Siteinfo Rotator', 'siteinfo-rotator' ), __( 'Siteinfo Rotator', 'siteinfo-rotator' ), 'manage_options', 'siteinfo-rotator', __NAMESPACE__ . '\\render_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'siteinfo_rotator', OPTION, array(
		'type'              => 'array',
		'sanitize_callback' => __NAMESPACE__ . '\\sanitize',
		'default'           => array(),
	) );
	add_settings_section( 'main', '', '__return_false', 'siteinfo-rotator' );

	add_settings_field( 'taglines', __( 'Taglines', 'siteinfo-rotator' ), function () {
		printf(
			'<textarea id="tr-taglines" name="%s[taglines]" rows="10" class="large-text">%s</textarea><p class="description">%s</p>',
			esc_attr( OPTION ),
			esc_textarea( implode( "\n", settings()['taglines'] ) ),
			esc_html__( 'One per line, plain text.', 'siteinfo-rotator' )
		);
	}, 'siteinfo-rotator', 'main', array( 'label_for' => 'tr-taglines' ) );

	add_settings_field( 'rotate', __( 'Keep rotating', 'siteinfo-rotator' ), function () {
		printf(
			'<label><input type="checkbox" id="tr-rotate" name="%s[rotate]" value="1" %s> %s</label>',
			esc_attr( OPTION ),
			checked( settings()['rotate'], true, false ),
			esc_html__( 'Change the tagline every few seconds after the page has loaded. If unchecked, a random tagline is picked once per page load.', 'siteinfo-rotator' )
		);
	}, 'siteinfo-rotator', 'main', array( 'label_for' => 'tr-rotate' ) );

	foreach ( array(
		'delay' => array( __( 'Seconds between changes (only when rotating)', 'siteinfo-rotator' ), 1, 3600 ),
		'fade'  => array( __( 'Fade time (milliseconds, 0 = none)', 'siteinfo-rotator' ), 0, 5000 ),
	) as $key => [ $label, $min, $max ] ) {
		add_settings_field( $key, $label, function () use ( $key, $min, $max ) {
			printf(
				'<input type="number" id="tr-%1$s" name="%2$s[%1$s]" value="%3$d" min="%4$d" max="%5$d" class="small-text">',
				esc_attr( $key ), esc_attr( OPTION ), (int) settings()[ $key ], $min, $max
			);
		}, 'siteinfo-rotator', 'main', array( 'label_for' => 'tr-' . $key ) );
	}
} );

function sanitize( $input ): array {
	$input = is_array( $input ) ? $input : array();
	$lines = preg_split( '/\R/', (string) wp_unslash( $input['taglines'] ?? '' ) );
	$lines = array_map( 'sanitize_text_field', $lines );

	return array(
		'taglines' => array_values( array_unique( array_filter( $lines, 'strlen' ) ) ),
		'rotate'   => ! empty( $input['rotate'] ),
		'delay'    => min( 3600, max( 1, (int) ( $input['delay'] ?? 10 ) ) ),
		'fade'     => min( 5000, max( 0, (int) ( $input['fade'] ?? 300 ) ) ),
	);
}

function render_page(): void {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'siteinfo_rotator' );
			do_settings_sections( 'siteinfo-rotator' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
