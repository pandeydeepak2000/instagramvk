<?php
/**
 * Twenty Twenty-Five functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */

if ( ! function_exists( 'twentytwentyfive_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_post_format_setup' );

if ( ! function_exists( 'twentytwentyfive_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_editor_style' );

if ( ! function_exists( 'twentytwentyfive_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'twentytwentyfive-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'twentytwentyfive-style',
			'path',
			get_parent_theme_file_path( $src )
		);
		// InstagramVK styles are enqueued in igvk_enqueue_assets() below.
	}
endif;
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_enqueue_styles' );

if ( ! function_exists( 'twentytwentyfive_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'twentytwentyfive' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_block_styles' );

if ( ! function_exists( 'twentytwentyfive_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_pattern_categories() {

		register_block_pattern_category(
			'twentytwentyfive_page',
			array(
				'label'       => __( 'Pages', 'twentytwentyfive' ),
				'description' => __( 'A collection of full page layouts.', 'twentytwentyfive' ),
			)
		);

		register_block_pattern_category(
			'twentytwentyfive_post-format',
			array(
				'label'       => __( 'Post formats', 'twentytwentyfive' ),
				'description' => __( 'A collection of post format patterns.', 'twentytwentyfive' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_pattern_categories' );

if ( ! function_exists( 'twentytwentyfive_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_register_block_bindings() {
		register_block_bindings_source(
			'twentytwentyfive/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'twentytwentyfive' ),
				'get_value_callback' => 'twentytwentyfive_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_bindings' );

if ( ! function_exists( 'twentytwentyfive_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function twentytwentyfive_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;

/* ==========================================================================
 * InstagramVK customisations
 * ========================================================================== */

/** Google AdSense publisher ID (same account as the other network sites). */
if ( ! defined( 'IGVK_ADSENSE_CLIENT' ) ) {
	define( 'IGVK_ADSENSE_CLIENT', 'ca-pub-5847188368436681' );
}

/** GA4 Measurement ID. Leave empty to disable. Create a separate GA4 stream for instagramvk.com and paste its ID here. */
if ( ! defined( 'IGVK_GA4_ID' ) ) {
	define( 'IGVK_GA4_ID', '' );
}

/** Google Search Console HTML-tag verification code for instagramvk.com (optional). */
if ( ! defined( 'IGVK_GSC_VERIFICATION' ) ) {
	define( 'IGVK_GSC_VERIFICATION', '' );
}

define( 'IGVK_ASSET_VERSION', '2.0.0' );

/**
 * Front-end assets: fonts + the single InstagramVK stylesheet.
 */
function igvk_enqueue_assets() {
	wp_enqueue_style(
		'igvk-fonts',
		'https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'igvk-theme',
		get_template_directory_uri() . '/assets/css/igvk-theme.css',
		array( 'twentytwentyfive-style' ),
		IGVK_ASSET_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'igvk_enqueue_assets', 20 );

/** Preconnect to font hosts for faster first paint. */
function igvk_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'igvk_resource_hints', 10, 2 );

/**
 * Google AdSense (Auto ads) + optional GA4 / Search Console tags.
 */
function igvk_head_tags() {
	if ( IGVK_GSC_VERIFICATION ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( IGVK_GSC_VERIFICATION ) . '" />' . "\n";
	}

	if ( IGVK_ADSENSE_CLIENT ) {
		echo '<meta name="google-adsense-account" content="' . esc_attr( IGVK_ADSENSE_CLIENT ) . '">' . "\n";
		echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr( IGVK_ADSENSE_CLIENT ) . '" crossorigin="anonymous"></script>' . "\n";
	}

	if ( IGVK_GA4_ID ) {
		?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( IGVK_GA4_ID ); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?php echo esc_js( IGVK_GA4_ID ); ?>');</script>
		<?php
	}
}
add_action( 'wp_head', 'igvk_head_tags', 2 );

/**
 * Serve /ads.txt dynamically as a fallback (a static ads.txt also ships in the web root).
 */
function igvk_ads_txt() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '';
	if ( '/ads.txt' === $path && IGVK_ADSENSE_CLIENT ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo 'google.com, ' . esc_html( str_replace( 'ca-', '', IGVK_ADSENSE_CLIENT ) ) . ", DIRECT, f08c47fec0942fa0\n";
		exit;
	}
}
add_action( 'init', 'igvk_ads_txt', 0 );

/**
 * Meta description, Open Graph, Twitter card and JSON-LD schema.
 * (WordPress core already prints rel=canonical on single posts/pages.)
 */
function igvk_seo_meta() {
	$site_name = get_bloginfo( 'name' );
	$logo_url  = home_url( '/wp-content/uploads/igvk-logo-512.png' );
	$default_desc = 'Practical, tested guides on Instagram growth, Reels, the algorithm, Instagram SEO and creator monetization — written for small and mid-sized creators.';

	if ( is_singular() ) {
		$post      = get_queried_object();
		$desc      = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 28, '…' );
		$desc      = wp_strip_all_tags( $desc );
		$url       = get_permalink( $post );
		$thumb_id  = get_post_thumbnail_id( $post );
		$image     = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'full' ) : $logo_url;
		$is_post   = is_singular( 'post' );

		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $desc ) );
		printf( '<meta property="og:type" content="%s" />' . "\n", $is_post ? 'article' : 'website' );
		printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( wp_strip_all_tags( get_the_title( $post ) ) ) );
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $desc ) );
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $url ) );
		printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( $site_name ) );
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";

		if ( $is_post ) {
			printf( '<meta property="article:published_time" content="%s" />' . "\n", esc_attr( get_the_date( 'c', $post ) ) );
			printf( '<meta property="article:modified_time" content="%s" />' . "\n", esc_attr( get_the_modified_date( 'c', $post ) ) );

			$schema = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'BlogPosting',
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'description'      => $desc,
				'image'            => $image,
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array(
					'@type' => 'Organization',
					'name'  => get_the_author_meta( 'display_name', $post->post_author ),
					'url'   => home_url( '/about-us/' ),
				),
				'publisher'        => array(
					'@type' => 'Organization',
					'name'  => $site_name,
					'logo'  => array( '@type' => 'ImageObject', 'url' => $logo_url ),
				),
				'mainEntityOfPage' => $url,
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
		}
		return;
	}

	if ( is_category() || is_tag() ) {
		$term = get_queried_object();
		$desc = $term->description ? wp_strip_all_tags( $term->description ) : sprintf( 'All InstagramVK guides about %s.', $term->name );
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $desc ) );
		if ( ! is_paged() ) {
			printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( get_term_link( $term ) ) );
		}
		return;
	}

	if ( is_front_page() || is_home() ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $default_desc ) );
		if ( ! is_paged() ) {
			printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( home_url( '/' ) ) );
		}
		echo '<meta property="og:type" content="website" />' . "\n";
		printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $site_name . ' – ' . get_bloginfo( 'description' ) ) );
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $default_desc ) );
		printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( home_url( '/' ) ) );
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $logo_url ) );

		$schema = array(
			'@context' => 'https://schema.org',
			'@type'    => 'WebSite',
			'name'     => $site_name,
			'url'      => home_url( '/' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}

	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow" />' . "\n";
	}
}
add_action( 'wp_head', 'igvk_seo_meta', 1 );

/** Favicon / app icon (used when no Site Icon is set in Customizer). */
function igvk_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	echo '<link rel="icon" href="' . esc_url( home_url( '/wp-content/uploads/igvk-logo-192.png' ) ) . '" sizes="192x192" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( home_url( '/wp-content/uploads/igvk-logo-192.png' ) ) . '" />' . "\n";
}
add_action( 'wp_head', 'igvk_favicon', 3 );

/** Shorter excerpts on cards. */
add_filter( 'excerpt_length', function () { return 26; }, 99 );

/** Estimated reading time + "last updated" line, shown under single-post titles. */
function igvk_reading_time_block( $block_content, $block ) {
	if ( ! is_singular( 'post' ) || empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'tbt-date-badge' ) ) {
		return $block_content;
	}
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', get_the_ID() ) ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );
	$extra   = '<span class="igvk-meta-pill">' . sprintf( '%d min read', $minutes ) . '</span>';
	if ( get_the_modified_date( 'Y-m-d' ) !== get_the_date( 'Y-m-d' ) ) {
		$extra .= '<span class="igvk-meta-pill">Updated ' . esc_html( get_the_modified_date( 'M j, Y' ) ) . '</span>';
	}
	return $block_content . $extra;
}
add_filter( 'render_block_core/post-date', 'igvk_reading_time_block', 10, 2 );

/** Author box + affiliate/independence note after single post content. */
function igvk_after_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$box  = '<aside class="igvk-author-box">';
	$box .= '<img src="' . esc_url( home_url( '/wp-content/uploads/igvk-logo-192.png' ) ) . '" alt="InstagramVK" width="64" height="64" loading="lazy" />';
	$box .= '<div><p class="igvk-author-name">Written by the InstagramVK Editorial Team</p>';
	$box .= '<p>We test Instagram growth and monetization tactics on our own and client accounts before we write about them. Spotted something outdated? <a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Tell us</a> and we will update the guide.</p>';
	$box .= '<p class="igvk-author-note">InstagramVK is independent and not affiliated with Instagram or Meta Platforms, Inc.</p></div>';
	$box .= '</aside>';
	return $content . $box;
}
add_filter( 'the_content', 'igvk_after_content', 20 );

/**
 * Security hardening.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Block username enumeration (?author=1).
if ( ! is_admin() && isset( $_REQUEST['author'] ) ) {
	wp_safe_redirect( home_url( '/' ), 301 );
	exit;
}

/**
 * Strip ?ver= from core/plugin assets, but keep it on InstagramVK theme assets
 * so browsers fetch the new CSS after each deploy (.htaccess caches CSS for a year).
 */
function igvk_remove_ver_css_js( $src ) {
	if ( false !== strpos( $src, '/assets/css/igvk-' ) ) {
		return $src;
	}
	if ( strpos( $src, '?ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'igvk_remove_ver_css_js', 9999 );
add_filter( 'script_loader_src', 'igvk_remove_ver_css_js', 9999 );
