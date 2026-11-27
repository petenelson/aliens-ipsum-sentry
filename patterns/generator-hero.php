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
	<figure class="ai-tracker">
		<div class="ai-tracker__screen" aria-hidden="true">
			<svg viewBox="0 0 320 222" class="ai-tracker__svg">
				<defs>
					<radialGradient id="aiTrackerBg" cx="50%" cy="96%" r="95%">
						<stop offset="0" stop-color="#0b2a44"/>
						<stop offset=".6" stop-color="#04121f"/>
						<stop offset="1" stop-color="#01060b"/>
					</radialGradient>
					<filter id="aiTrackerGlow" x="-20%" y="-20%" width="140%" height="140%">
						<feGaussianBlur stdDeviation="2.4" result="b"/>
						<feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
					</filter>
					<filter id="aiTrackerBloom" x="-300%" y="-300%" width="700%" height="700%">
						<feGaussianBlur in="SourceGraphic" stdDeviation="9" result="wide"/>
						<feGaussianBlur in="SourceGraphic" stdDeviation="3" result="near"/>
						<feMerge><feMergeNode in="wide"/><feMergeNode in="wide"/><feMergeNode in="near"/><feMergeNode in="SourceGraphic"/></feMerge>
					</filter>
					<clipPath id="aiTrackerDome"><rect x="0" y="0" width="320" height="212"/></clipPath>
				</defs>
				<rect width="320" height="222" fill="url(#aiTrackerBg)"/>
				<g clip-path="url(#aiTrackerDome)">
					<g class="ai-tracker__grid" fill="none" stroke="#5fd4ff" stroke-linecap="round" filter="url(#aiTrackerGlow)">
						<path d="M341.0 193.0 A182 182 0 0 0 -21.0 193.0" stroke-width="2.6"/>
						<path d="M326.3 176.7 A170 170 0 0 0 -6.3 176.7" stroke-width="5" stroke-dasharray="1.6 10" stroke-opacity=".75"/>
						<path d="M215.1 123.8 A104 104 0 0 0 104.9 123.8" stroke-width="2"/>
						<g stroke-width="1.6"><line x1="208.8" y1="120.2" x2="212.1" y2="114.0"/><line x1="202.3" y1="117.0" x2="203.9" y2="113.3"/><line x1="195.6" y1="114.3" x2="196.9" y2="110.5"/><line x1="188.7" y1="112.0" x2="190.6" y2="105.3"/><line x1="181.6" y1="110.3" x2="182.5" y2="106.4"/><line x1="174.5" y1="109.0" x2="175.0" y2="105.1"/><line x1="167.3" y1="108.3" x2="167.7" y2="101.3"/><line x1="160.0" y1="108.0" x2="160.0" y2="104.0"/><line x1="152.7" y1="108.3" x2="152.5" y2="104.3"/><line x1="145.5" y1="109.0" x2="144.6" y2="102.1"/><line x1="138.4" y1="110.3" x2="137.5" y2="106.4"/><line x1="131.3" y1="112.0" x2="130.2" y2="108.2"/><line x1="124.4" y1="114.3" x2="122.0" y2="107.7"/><line x1="117.7" y1="117.0" x2="116.1" y2="113.3"/><line x1="111.2" y1="120.2" x2="109.3" y2="116.6"/></g>
						<path d="M222.0 212.0 A62 62 0 0 0 98.0 212.0" stroke-width="3"/>
						<g stroke-width="1.8" stroke-opacity=".9"><line x1="92.4" y1="181.9" x2="-11.0" y2="149.8"/><line x1="118.6" y1="150.7" x2="71.8" y2="52.8"/><line x1="151.0" y1="138.6" x2="128.4" y2="32.8"/><line x1="190.1" y1="144.4" x2="245.4" y2="51.3"/><line x1="224.1" y1="175.0" x2="309.1" y2="107.6"/></g>
						<g fill="#5fd4ff" stroke="none"><circle cx="92.4" cy="181.9" r="3.6"/><circle cx="118.6" cy="150.7" r="3.6"/><circle cx="151.0" cy="138.6" r="3.6"/><circle cx="190.1" cy="144.4" r="3.6"/><circle cx="224.1" cy="175.0" r="3.6"/></g>
					</g>
					<circle class="ai-tracker__wake" cx="160" cy="212" r="56" fill="none" stroke="#5fd4ff" stroke-width="16" opacity="0"/>
					<circle class="ai-tracker__pulse" cx="160" cy="212" r="62" fill="none" stroke="#a6ecff" stroke-width="3.5" opacity="0" filter="url(#aiTrackerGlow)"/>
					<g class="ai-tracker__blips" fill="#b8f0ff" filter="url(#aiTrackerBloom)">
						<circle class="ai-blip" cx="67.7" cy="93.8" r="9" opacity=".85"/>
						<circle class="ai-blip" cx="269.1" cy="95.0" r="9" opacity=".7"/>
						<circle class="ai-blip" cx="142.8" cy="47.9" r="9" opacity=".5"/>
					</g>
				</g>
			</svg>
			<figcaption class="ai-tracker__bar">
				<span class="ai-tracker__code" data-ai-tracker-fems>FE.M.S. 0.044.60</span>
				<span class="ai-tracker__range"><span class="ai-tracker__m" data-ai-tracker-m>24</span><span class="ai-tracker__cm" data-ai-tracker-cm>50</span><span class="ai-tracker__unit">m</span></span>
				<span class="ai-tracker__code" data-ai-tracker-cx>CX. 56/28.04</span>
			</figcaption>
		</div>
		<button type="button" class="ai-tracker__sound" aria-pressed="false" hidden>
			<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path d="M4 9h4l5-4v14l-5-4H4z" fill="currentColor"/>
				<path class="ai-tracker__waves" d="M16 8.5a5 5 0 0 1 0 7M18.5 6a8.5 8.5 0 0 1 0 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				<path class="ai-tracker__mute" d="M16 9l5 6M21 9l-5 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
			</svg>
			<span class="screen-reader-text"><?php esc_html_e( 'Motion tracker sound', 'aliens-ipsum-sentry' ); ?></span>
		</button>
	</figure>
	<!-- /wp:html -->
</div>
<!-- /wp:group -->
