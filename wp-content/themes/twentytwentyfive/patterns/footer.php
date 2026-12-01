<?php
/**
 * Title: Footer
 * Slug: twentytwentyfive/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: InstagramVK site footer.
 */
$home_url = home_url( '/' );
$logo_url = home_url( '/wp-content/uploads/igvk-nav-logo-96.jpg' );
$recent   = get_posts(
	array(
		'numberposts'      => 4,
		'post_status'      => 'publish',
		'suppress_filters' => false,
	)
);
?>
<!-- wp:html -->
<footer class="igvk-footer">
	<div class="igvk-footer-inner">
		<div class="igvk-footer-grid">
			<div class="igvk-footer-col igvk-footer-about">
				<a href="<?php echo esc_url( $home_url ); ?>" class="igvk-logo-link">
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="" class="igvk-logo-img" width="44" height="44" loading="lazy" />
					<span class="igvk-brand-text">
						<span class="igvk-brand-title">Instagram<span class="igvk-gradient-text">VK</span></span>
						<span class="igvk-brand-sub">Creator Growth Lab</span>
					</span>
				</a>
				<p class="igvk-footer-desc">
					Practical, no-hype guides on Instagram Reels, the algorithm, Instagram SEO and creator monetization. Written for small and mid-sized creators who want steady, honest growth.
				</p>
				<a class="igvk-footer-mail" href="mailto:contact@instagramvk.com">contact@instagramvk.com</a>
			</div>

			<div class="igvk-footer-col">
				<h2 class="igvk-footer-heading">Topics</h2>
				<ul class="igvk-footer-links">
					<li><a href="<?php echo esc_url( $home_url . 'category/reels-growth/' ); ?>">Reels Growth</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'category/instagram-growth/' ); ?>">Instagram Growth &amp; SEO</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'category/creator-monetization/' ); ?>">Creator Monetization</a></li>
				</ul>
			</div>

			<div class="igvk-footer-col">
				<h2 class="igvk-footer-heading">Company</h2>
				<ul class="igvk-footer-links">
					<li><a href="<?php echo esc_url( $home_url . 'about-us/' ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'contact-us/' ); ?>">Contact Us</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'privacy-policy/' ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'terms-of-service/' ); ?>">Terms of Service</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'disclaimer/' ); ?>">Disclaimer</a></li>
				</ul>
			</div>

			<div class="igvk-footer-col">
				<h2 class="igvk-footer-heading">Latest Guides</h2>
				<ul class="igvk-footer-links igvk-footer-recent">
					<?php foreach ( $recent as $p ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title( $p ) ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>

		<div class="igvk-footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> InstagramVK.com. All rights reserved.</p>
			<p class="igvk-footer-legal">InstagramVK is an independent publication and is not affiliated with, endorsed by, or sponsored by Instagram or Meta Platforms, Inc.</p>
		</div>
	</div>
</footer>
<!-- /wp:html -->
