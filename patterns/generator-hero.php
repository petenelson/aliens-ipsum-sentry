<?php
/**
 * Title: Generator hero
 * Slug: aliens-ipsum-sentry/generator-hero
 * Categories: banner
 * Description: Headline, short pitch, and an animated motion tracker. Sits above the [anyipsum-form] shortcode.
 * Inserter: true
 */
?>
<!-- wp:group {"align":"wide","className":"ai-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide ai-hero">
	<!-- wp:group {"className":"ai-hero__copy","layout":{"type":"default"}} -->
	<div class="wp-block-group ai-hero__copy">
		<!-- wp:paragraph {"className":"ai-kicker"} -->
		<p class="ai-kicker"><?php esc_html_e( 'Filler text generator', 'aliens-ipsum-sentry' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:heading {"level":1,"className":"ai-hero__title"} -->
		<h1 class="wp-block-heading ai-hero__title"><?php echo wp_kses_post( __( 'Lorem ipsum,<br>Colonial Marines style.', 'aliens-ipsum-sentry' ) ); ?></h1>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"className":"ai-hero__lede"} -->
		<p class="ai-hero__lede"><?php esc_html_e( 'Placeholder copy drawn from the finest dialogue ever recorded on LV&#8209;426. Pick how many paragraphs you need, then let it rip.', 'aliens-ipsum-sentry' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<!-- wp:html -->
	<figure class="ai-tracker" aria-hidden="true">
		<svg viewBox="0 0 200 200" class="ai-tracker__svg">
			<defs>
				<radialGradient id="aiTrackerGlow" cx="50%" cy="100%" r="100%">
					<stop offset="0" stop-color="#5dff8f" stop-opacity=".18"/>
					<stop offset="1" stop-color="#5dff8f" stop-opacity="0"/>
				</radialGradient>
				<clipPath id="aiFan"><path d="M100 190 L8 40 A170 170 0 0 1 192 40 Z"/></clipPath>
			</defs>
			<g clip-path="url(#aiFan)">
				<rect width="200" height="200" fill="url(#aiTrackerGlow)"/>
				<g class="ai-tracker__rings" fill="none" stroke="#5dff8f" stroke-opacity=".35">
					<circle cx="100" cy="190" r="45"/><circle cx="100" cy="190" r="90"/><circle cx="100" cy="190" r="135"/>
				</g>
				<g stroke="#5dff8f" stroke-opacity=".25">
					<line x1="100" y1="190" x2="100" y2="10"/><line x1="100" y1="190" x2="25" y2="40"/><line x1="100" y1="190" x2="175" y2="40"/>
				</g>
				<circle class="ai-tracker__pulse" cx="100" cy="190" r="10" fill="none" stroke="#5dff8f" stroke-width="2"/>
				<g class="ai-tracker__blips" fill="#c8ffd8">
					<circle class="ai-blip ai-blip--1" cx="70" cy="70" r="4.5"/>
					<circle class="ai-blip ai-blip--2" cx="128" cy="96" r="4"/>
					<circle class="ai-blip ai-blip--3" cx="112" cy="52" r="3.5"/>
				</g>
			</g>
			<path d="M100 190 L8 40 A170 170 0 0 1 192 40 Z" fill="none" stroke="#5dff8f" stroke-opacity=".6" stroke-width="1.5"/>
		</svg>
		<figcaption class="ai-tracker__readout"><span class="ai-tracker__range">17</span><span class="ai-tracker__unit">m</span></figcaption>
	</figure>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
