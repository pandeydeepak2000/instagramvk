<?php
/**
 * Title: Header
 * Slug: twentytwentyfive/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: InstagramVK site header with responsive navigation.
 */
$home_url = home_url( '/' );
$logo_url = home_url( '/wp-content/uploads/igvk-nav-logo-96.jpg' );

$nav = array(
	array( 'Home', $home_url, is_front_page() || is_home() ),
	array( 'Reels', $home_url . 'category/reels-growth/', is_category( 'reels-growth' ) ),
	array( 'Growth &amp; SEO', $home_url . 'category/instagram-growth/', is_category( 'instagram-growth' ) ),
	array( 'Monetization', $home_url . 'category/creator-monetization/', is_category( 'creator-monetization' ) ),
	array( 'About', $home_url . 'about-us/', is_page( 'about-us' ) ),
	array( 'Contact', $home_url . 'contact-us/', is_page( 'contact-us' ) ),
);
?>
<!-- wp:html -->
<header class="igvk-header" id="igvk-header">
	<div class="igvk-header-inner">
		<a href="<?php echo esc_url( $home_url ); ?>" class="igvk-logo-link" aria-label="InstagramVK home">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="" class="igvk-logo-img" width="44" height="44" />
			<span class="igvk-brand-text">
				<span class="igvk-brand-title">Instagram<span class="igvk-gradient-text">VK</span></span>
				<span class="igvk-brand-sub">Creator Growth Lab</span>
			</span>
		</a>

		<nav class="igvk-nav" id="igvk-nav" aria-label="Main navigation">
			<ul class="igvk-nav-list">
				<?php foreach ( $nav as $item ) : ?>
					<li><a href="<?php echo esc_url( $item[1] ); ?>" class="igvk-nav-item<?php echo $item[2] ? ' is-active' : ''; ?>"<?php echo $item[2] ? ' aria-current="page"' : ''; ?>><?php echo $item[0]; ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="igvk-header-actions">
			<a href="<?php echo esc_url( $home_url . '?s=' ); ?>" class="igvk-icon-btn" aria-label="Search" onclick="event.preventDefault();document.getElementById('igvk-search').classList.toggle('is-open');document.getElementById('igvk-search-input').focus();">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
			</a>
			<button class="igvk-mobile-toggle" type="button" aria-label="Open menu" aria-controls="igvk-nav" aria-expanded="false" onclick="var h=document.getElementById('igvk-header');var o=h.classList.toggle('is-menu-open');this.setAttribute('aria-expanded',o);">
				<span class="igvk-bar"></span><span class="igvk-bar"></span><span class="igvk-bar"></span>
			</button>
		</div>
	</div>
	<form class="igvk-search" id="igvk-search" role="search" method="get" action="<?php echo esc_url( $home_url ); ?>">
		<label class="screen-reader-text" for="igvk-search-input">Search guides</label>
		<input type="search" id="igvk-search-input" name="s" placeholder="Search guides: Reels, captions, brand deals…" />
		<button type="submit">Search</button>
	</form>
</header>
<!-- /wp:html -->
