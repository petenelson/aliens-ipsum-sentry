<?php
/**
 * Aliens Ipsum theme functions.
 *
 * @package AliensIpsum
 */

namespace AliensIpsum\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const VERSION = '1.0.0';

/**
 * Theme supports and editor styles.
 *
 * @return void
 */
function setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 480,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\setup' );

/**
 * Front-end CSS and JS.
 *
 * @return void
 */
function enqueue_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style(
		'aliens-ipsum',
		$uri . '/assets/css/theme.css',
		array(),
		VERSION . '.' . filemtime( $dir . '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'aliens-ipsum',
		$uri . '/assets/js/theme.js',
		array(),
		VERSION . '.' . filemtime( $dir . '/assets/js/theme.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\enqueue_assets' );

/**
 * Wraps the [anyipsum-form] shortcode output in a console layout.
 *
 * The plugin prints the generated paragraphs before the form. The wrapper lets
 * CSS place the control panel first and the monitor second.
 *
 * @param string $output Shortcode HTML.
 * @param string $tag    Shortcode tag.
 * @return string
 */
function wrap_generator( $output, $tag ) {
	if ( 'anyipsum-form' !== $tag ) {
		return $output;
	}

	$has_output = false !== strpos( $output, 'ai-monitor' );

	return sprintf(
		'<div class="ai-console%s">%s</div>',
		$has_output ? ' ai-console--has-output' : '',
		$output
	);
}
add_filter( 'do_shortcode_tag', __NAMESPACE__ . '\wrap_generator', 10, 2 );

/**
 * Adds a panel heading above the generator form.
 *
 * @param string $form Form HTML.
 * @return string
 */
function form_chrome( $form ) {
	$heading = sprintf(
		'<div class="ai-panel__head"><span class="ai-panel__led" aria-hidden="true"></span><span class="ai-panel__label">%s</span><span class="ai-panel__id" aria-hidden="true">M-56A2 / CTRL</span></div>',
		esc_html__( 'Generator controls', 'aliens-ipsum' )
	);

	return '<div class="ai-panel">' . $heading . $form . '</div>';
}
add_filter( 'anyipsum-form', __NAMESPACE__ . '\form_chrome' );

/**
 * Puts the generated paragraphs inside a CRT monitor with copy buttons.
 *
 * @param string $output     Output HTML from the plugin.
 * @param array  $paragraphs Generated paragraphs.
 * @return string
 */
function output_chrome( $output, $paragraphs ) {
	$count = is_array( $paragraphs ) ? count( $paragraphs ) : 0;

	$label = sprintf(
		/* translators: %d: number of paragraphs generated. */
		_n( '%d paragraph received', '%d paragraphs received', $count, 'aliens-ipsum' ),
		$count
	);

	ob_start();
	?>
	<section class="ai-monitor" aria-label="<?php esc_attr_e( 'Generated filler text', 'aliens-ipsum' ); ?>">
		<header class="ai-monitor__head">
			<span class="ai-monitor__status"><span class="ai-panel__led ai-panel__led--on" aria-hidden="true"></span><?php echo esc_html( $label ); ?></span>
			<span class="ai-monitor__actions">
				<button type="button" class="ai-btn ai-btn--ghost" data-ai-copy="text"><?php esc_html_e( 'Copy text', 'aliens-ipsum' ); ?></button>
				<button type="button" class="ai-btn ai-btn--ghost" data-ai-copy="html"><?php esc_html_e( 'Copy HTML', 'aliens-ipsum' ); ?></button>
			</span>
		</header>
		<div class="ai-monitor__screen">
			<?php echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built and filtered by the Any Ipsum plugin. ?>
		</div>
		<p class="ai-monitor__toast" role="status" aria-live="polite"></p>
	</section>
	<?php
	return ob_get_clean();
}
add_filter( 'anyipsum-form-output', __NAMESPACE__ . '\output_chrome', 10, 2 );
