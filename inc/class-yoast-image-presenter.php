<?php
/**
 * Yoast Open Graph image presenter that also prints og:image:alt.
 *
 * Loaded only from the wpseo_frontend_presenters filter, so Yoast's classes
 * are guaranteed to exist.
 *
 * @package AliensIpsumSentry
 */

namespace AliensIpsum\Sentry;

use Yoast\WP\SEO\Presenters\Open_Graph\Image_Presenter;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Same as Yoast's presenter, plus og:image:alt for any image that carries an
 * `alt` key (such as the theme's share_image() fallback).
 */
class Yoast_Image_Presenter extends Image_Presenter {

	/**
	 * Image tags that we output for each image.
	 *
	 * @var array<string>
	 */
	protected static $image_tags = array(
		'width'  => 'width',
		'height' => 'height',
		'type'   => 'type',
		'alt'    => 'alt',
	);
}
