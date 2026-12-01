<?php
/**
 * Title: Hidden blog heading
 * Slug: twentytwentyfive/hidden-blog-heading
 * Description: InstagramVK homepage hero + section heading.
 * Inserter: no
 */
$home_url = home_url( '/' );
$count    = (int) wp_count_posts()->publish;
?>
<!-- wp:html -->
<?php if ( ! is_paged() ) : ?>
<section class="igvk-hero">
	<div class="igvk-hero-inner">
		<div class="igvk-hero-copy">
			<span class="igvk-eyebrow">Reels · Algorithm · Instagram SEO · Brand deals</span>
			<h1 class="igvk-hero-title">Grow on Instagram with strategies that <span class="igvk-gradient-text">actually work</span></h1>
			<p class="igvk-hero-subtitle">Step-by-step guides for creators and small brands: write better hooks and captions, get discovered in search, understand the algorithm, and turn your audience into income.</p>
			<div class="igvk-hero-ctas">
				<a class="igvk-btn igvk-btn-primary" href="#latest">Read the latest guides</a>
				<a class="igvk-btn igvk-btn-ghost" href="<?php echo esc_url( $home_url . 'about-us/' ); ?>">About InstagramVK</a>
			</div>
		</div>
		<div class="igvk-hero-topics" aria-label="Browse topics">
			<a class="igvk-topic-card" href="<?php echo esc_url( $home_url . 'category/reels-growth/' ); ?>">
				<span class="igvk-topic-icon" aria-hidden="true">▶</span>
				<span><strong>Reels Growth</strong><small>Hooks, retention, formats</small></span>
			</a>
			<a class="igvk-topic-card" href="<?php echo esc_url( $home_url . 'category/instagram-growth/' ); ?>">
				<span class="igvk-topic-icon" aria-hidden="true">#</span>
				<span><strong>Growth &amp; SEO</strong><small>Algorithm, captions, search</small></span>
			</a>
			<a class="igvk-topic-card" href="<?php echo esc_url( $home_url . 'category/creator-monetization/' ); ?>">
				<span class="igvk-topic-icon" aria-hidden="true">$</span>
				<span><strong>Monetization</strong><small>Brand deals, products, rates</small></span>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<div class="igvk-section-header" id="latest">
	<h2 class="igvk-section-title">Latest guides</h2>
	<span class="igvk-badge-count"><?php echo esc_html( $count ); ?> articles</span>
</div>
<!-- /wp:html -->
