<?php
/**
 * Aliens Ipsum theme functions.
 *
 * @package AliensIpsumSentry
 */

namespace AliensIpsum\Sentry;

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
		'aliens-ipsum-sentry',
		$uri . '/assets/css/theme.css',
		array(),
		VERSION . '.' . filemtime( $dir . '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'aliens-ipsum-sentry',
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
 * Sentry-style screen header: unit badges either side of a two-line title.
 *
 * @param string $unit  Unit letter shown in the circled badges.
 * @param string $title Second title line.
 * @return string
 */
function screen_head( $unit, $title ) {
	$badge = sprintf( '<span class="ai-badge" aria-hidden="true">%s</span>', esc_html( $unit ) );

	return sprintf(
		'<div class="ai-screen__head">%1$s<div class="ai-screen__title"><span class="ai-screen__model">UA 571-L</span><span class="ai-screen__name">%2$s</span></div>%1$s</div>',
		$badge,
		esc_html( $title )
	);
}

/**
 * Keeps the visitor's choices in the form after a generate.
 *
 * The plugin always prints value="5" for the paragraph count and always checks
 * the start-with box, so the next submit would silently revert both. Only
 * applies once the form has been submitted (a type is in the query string).
 *
 * @param string $form Form HTML.
 * @return string
 */
function remember_choices( $form ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only GET form, used for display.
	if ( ! isset( $_GET['type'] ) ) {
		return $form;
	}

	if ( isset( $_GET['paras'] ) ) {
		$paras = max( 1, min( 99, absint( wp_unslash( $_GET['paras'] ) ) ) );
		$form  = preg_replace( '#(name="paras" value=")\d*(")#', '${1}' . $paras . '${2}', $form );
	}

	if ( empty( $_GET['start-with-lorem'] ) ) {
		$form = preg_replace( '#(id="start-with-lorem"[^>]*?)\s+checked="checked"#', '$1', $form );
	}
	// phpcs:enable

	return $form;
}

/**
 * Turns the generator form into a sentry control grid.
 *
 * Adds headings to the label-less rows, drops the trailing colons, and wraps
 * the form in the screen frame.
 *
 * @param string $form Form HTML.
 * @return string
 */
function form_chrome( $form ) {
	$form = remember_choices( $form );

	$form = preg_replace( '#(<td class="anyipsum-left-cell">[^<]*?):\s*(</td>)#', '$1$2', $form );

	$form = preg_replace(
		'#(<tr class="anyipsum-start-with">\s*<td class="anyipsum-left-cell">)\s*(</td>)#',
		'$1' . esc_html__( 'Opener', 'aliens-ipsum-sentry' ) . '$2',
		$form
	);

	$form = preg_replace(
		'#(<tr class="anyipsum-submit">\s*<td class="anyipsum-left-cell">)\s*(</td>)#',
		'$1' . esc_html__( 'Fire control', 'aliens-ipsum-sentry' ) . '$2',
		$form
	);

	return '<div class="ai-panel"><div class="ai-screen">'
		. screen_head( 'A', __( 'Remote Ipsum Weapon System', 'aliens-ipsum-sentry' ) )
		. $form
		. '</div></div>';
}
add_filter( 'anyipsum-form', __NAMESPACE__ . '\form_chrome' );

/**
 * Puts the generated paragraphs on a sentry firing monitor with gauges.
 *
 * Rounds remaining starts from a 500-round drum and drops one per word.
 * Time at 100% is the reading time at 250 words per minute.
 *
 * @param string $output     Output HTML from the plugin.
 * @param array  $paragraphs Generated paragraphs.
 * @return string
 */
function output_chrome( $output, $paragraphs ) {
	$paragraphs = is_array( $paragraphs ) ? $paragraphs : array();
	$count      = count( $paragraphs );
	$words      = str_word_count( wp_strip_all_tags( implode( ' ', $paragraphs ) ) );
	$drum       = 500;
	$remaining  = max( 0, $drum - $words );
	$seconds    = $words / 250 * 60;
	$temp       = min( 1, $words / $drum );
	$range      = min( 1, $count / 20 );

	$label = sprintf(
		/* translators: %d: number of paragraphs generated. */
		_n( '%d paragraph received', '%d paragraphs received', $count, 'aliens-ipsum-sentry' ),
		$count
	);

	$summary = sprintf(
		/* translators: 1: word count, 2: reading time in seconds. */
		__( '%1$d words, about %2$d seconds to read.', 'aliens-ipsum-sentry' ),
		$words,
		(int) round( $seconds )
	);

	ob_start();
	?>
	<section class="ai-monitor" aria-label="<?php esc_attr_e( 'Generated filler text', 'aliens-ipsum-sentry' ); ?>">
		<div class="ai-screen ai-screen--fire">
			<?php echo screen_head( 'B', __( 'Remote Ipsum Weapon System', 'aliens-ipsum-sentry' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in screen_head(). ?>
			<div class="ai-monitor__head">
				<span class="ai-monitor__status"><?php echo esc_html( $label ); ?></span>
				<button type="button" class="ai-cell-btn" data-ai-copy="text"><?php esc_html_e( 'Copy text', 'aliens-ipsum-sentry' ); ?></button>
				<button type="button" class="ai-cell-btn" data-ai-copy="html"><?php esc_html_e( 'Copy HTML', 'aliens-ipsum-sentry' ); ?></button>
			</div>
			<div class="ai-monitor__body">
				<div class="ai-monitor__screen">
					<?php echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built and filtered by the Any Ipsum plugin. ?>
				</div>
				<aside class="ai-gauges" aria-label="<?php esc_attr_e( 'Readouts', 'aliens-ipsum-sentry' ); ?>">
					<p class="screen-reader-text"><?php echo esc_html( $summary ); ?></p>
					<div class="ai-readout" aria-hidden="true">
						<span class="ai-readout__label"><?php esc_html_e( 'Rounds remaining', 'aliens-ipsum-sentry' ); ?></span>
						<span class="ai-readout__value">
							<span class="ai-readout__arrow">&#9654;</span>
							<span class="ai-readout__box<?php echo 0 === $remaining ? ' is-empty' : ''; ?>" data-ai-count="<?php echo esc_attr( $remaining ); ?>" data-ai-from="<?php echo esc_attr( $drum ); ?>"><?php echo esc_html( str_pad( (string) $remaining, 3, '0', STR_PAD_LEFT ) ); ?></span>
						</span>
					</div>
					<div class="ai-readout" aria-hidden="true">
						<span class="ai-readout__label"><?php esc_html_e( 'Time at 100%', 'aliens-ipsum-sentry' ); ?> <small>(secs)</small></span>
						<span class="ai-readout__value">
							<span class="ai-readout__box" data-ai-count="<?php echo esc_attr( number_format( $seconds, 2, '.', '' ) ); ?>" data-ai-decimals="2"><?php echo esc_html( number_format( $seconds, 2, '.', '' ) ); ?></span>
						</span>
					</div>
					<div class="ai-bars" aria-hidden="true">
						<div class="ai-bar" style="--ai-fill: <?php echo esc_attr( round( $temp, 3 ) ); ?>">
							<span class="ai-bar__label"><?php esc_html_e( 'Temp', 'aliens-ipsum-sentry' ); ?></span>
							<span class="ai-bar__track"><span class="ai-bar__fill"></span></span>
						</div>
						<div class="ai-bar" style="--ai-fill: <?php echo esc_attr( round( $range, 3 ) ); ?>">
							<span class="ai-bar__label">R(M)</span>
							<span class="ai-bar__track"><span class="ai-bar__fill"></span></span>
						</div>
					</div>
				</aside>
			</div>
			<p class="ai-monitor__toast" role="status" aria-live="polite"></p>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_filter( 'anyipsum-form-output', __NAMESPACE__ . '\output_chrome', 10, 2 );

/**
 * Capitalizes the word after a start-with phrase that ends a sentence.
 *
 * The plugin lowercases the first generated word before prepending the
 * start-with text, which suits "Lorem ipsum dolor amet ..." but not a phrase
 * that ends in . ! or ?, where the next word starts a new sentence.
 *
 * @param array $paragraphs Generated paragraphs.
 * @return array
 */
function capitalize_after_opener( $paragraphs ) {
	if ( ! is_array( $paragraphs ) || empty( $paragraphs[0] ) || ! is_string( $paragraphs[0] ) ) {
		return $paragraphs;
	}

	$opener = trim( (string) apply_filters( 'anyipsum-setting-get', '', 'anyipsum-settings-general', 'start-with' ) );

	if ( '' === $opener || ! preg_match( '/[.!?]["\'\x{2019}\x{201D})]*$/u', $opener ) ) {
		return $paragraphs;
	}

	$pattern = '/^(' . preg_quote( $opener, '/' ) . '\s+)(\p{Ll})/u';

	$paragraphs[0] = preg_replace_callback(
		$pattern,
		function ( $m ) {
			return $m[1] . mb_strtoupper( $m[2] );
		},
		$paragraphs[0]
	);

	return $paragraphs;
}
add_filter( 'anyipsum-generated-filler', __NAMESPACE__ . '\capitalize_after_opener' );

/**
 * Default social sharing image shipped with the theme.
 *
 * @return array{url: string, width: int, height: int, type: string, alt: string}
 */
function share_image() {
	return array(
		'url'    => get_template_directory_uri() . '/assets/images/og-image.jpg',
		'width'  => 1200,
		'height' => 630,
		'type'   => 'image/jpeg',
		'alt'    => __( 'Aliens Ipsum: Lorem ipsum, Colonial Marines style.', 'aliens-ipsum-sentry' ),
	);
}

/**
 * Gives Yoast the theme's share image as a last resort.
 *
 * Runs after Yoast has collected the page's own image (featured image or the
 * per-page social image), and only adds ours when there is none and no
 * site-wide default image is set in Yoast's settings.
 *
 * @param object $container Yoast\WP\SEO\Values\Open_Graph\Images.
 * @return void
 */
function yoast_share_image( $container ) {
	if ( ! is_object( $container ) || ! method_exists( $container, 'has_images' ) || $container->has_images() ) {
		return;
	}

	if ( function_exists( 'YoastSEO' ) ) {
		$options = YoastSEO()->helpers->options;
		if ( $options->get( 'og_default_image_id', '' ) || $options->get( 'og_default_image', '' ) ) {
			return;
		}
	}

	$container->add_image( share_image() );
}
add_action( 'wpseo_add_opengraph_additional_images', __NAMESPACE__ . '\yoast_share_image' );

/**
 * Swaps Yoast's Open Graph image presenter for one that also prints
 * og:image:alt, so the theme's share image alt text reaches the page.
 *
 * @param array $presenters Yoast presenter instances.
 * @return array
 */
function yoast_image_alt_presenter( $presenters ) {
	if ( ! is_array( $presenters ) || ! class_exists( '\Yoast\WP\SEO\Presenters\Open_Graph\Image_Presenter' ) ) {
		return $presenters;
	}

	require_once __DIR__ . '/inc/class-yoast-image-presenter.php';

	foreach ( $presenters as $i => $presenter ) {
		if ( get_class( $presenter ) === 'Yoast\WP\SEO\Presenters\Open_Graph\Image_Presenter' ) {
			$presenters[ $i ] = new Yoast_Image_Presenter();
		}
	}

	return $presenters;
}
add_filter( 'wpseo_frontend_presenters', __NAMESPACE__ . '\yoast_image_alt_presenter' );

/**
 * Basic share image tags when Yoast is not active.
 *
 * @return void
 */
function fallback_share_tags() {
	if ( defined( 'WPSEO_VERSION' ) ) {
		return;
	}

	$image = share_image();

	printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image['url'] ) );
	printf( '<meta property="og:image:width" content="%d" />' . "\n", (int) $image['width'] );
	printf( '<meta property="og:image:height" content="%d" />' . "\n", (int) $image['height'] );
	printf( '<meta property="og:image:alt" content="%s" />' . "\n", esc_attr( $image['alt'] ) );
	printf( '<meta name="twitter:card" content="summary_large_image" />' . "\n" );
	printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_url( $image['url'] ) );
}
add_action( 'wp_head', __NAMESPACE__ . '\fallback_share_tags', 5 );

/**
 * Theme icons, used only until a Site Icon is set in the Customizer.
 *
 * @return void
 */
function fallback_icons() {
	if ( has_site_icon() ) {
		return;
	}

	$base = get_template_directory_uri() . '/assets/images/';

	printf( '<link rel="icon" href="%s" type="image/svg+xml" />' . "\n", esc_url( $base . 'icon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png" />' . "\n", esc_url( $base . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s" />' . "\n", esc_url( $base . 'apple-touch-icon.png' ) );
	printf( '<meta name="theme-color" content="#05080a" />' . "\n" );
}
add_action( 'wp_head', __NAMESPACE__ . '\fallback_icons', 6 );
