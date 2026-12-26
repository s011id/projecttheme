<?php

/**
 * Helper: detect the current page's first ACF module layout (cached per request).
 */
function projecttheme_get_first_module_layout(): array {
	static $cached = null;
	if ( null !== $cached ) {
		return $cached;
	}

	$cached = array(
		'layout' => '',
		'module' => array(),
	);

	if ( function_exists( 'projecttheme_is_submit_route' ) && projecttheme_is_submit_route() ) {
		$cached['layout'] = 'submit_cover';
		return $cached;
	}

	if ( function_exists( 'projecttheme_is_kinetic_landing' ) && projecttheme_is_kinetic_landing() ) {
		return $cached;
	}

	if ( function_exists( 'get_field' ) ) {
		$post_id = get_queried_object_id();
		if ( $post_id ) {
			$modules = get_field( 'page_modules', $post_id );
			if ( is_array( $modules ) && ! empty( $modules[0]['acf_fc_layout'] ) ) {
				$cached['layout'] = (string) $modules[0]['acf_fc_layout'];
				$cached['module'] = $modules[0];
			}
		}
	}

	return $cached;
}

/**
 * Add server-side hero body classes before <header> renders so transparent white
 * headers over dark photo covers paint cleanly on Frame 0 with zero white-bar flash.
 */
function projecttheme_hero_body_classes( array $classes ): array {
	$first  = projecttheme_get_first_module_layout();
	$layout = $first['layout'];

	$dark_layouts = array( 'main_pages_desktop', 'home_desktop', 'workshops', 'open_atelier', 'submit_cover' );
	if ( in_array( $layout, $dark_layouts, true ) ) {
		$classes[] = 'has-dark-hero';
	}

	if ( 'home_desktop' === $layout ) {
		$classes[] = 'has-home-hero';
	}

	return array_unique( $classes );
}
add_filter( 'body_class', 'projecttheme_hero_body_classes', 25 );

/**
 * Preload critical local fonts and active page cover image in <head> so first
 * paint occurs with zero font-swap jump and zero dark-box cover pop-in.
 */
function projecttheme_preload_critical_assets(): void {
	$theme_uri  = get_template_directory_uri();
	$theme_path = get_template_directory();

	$is_landing = function_exists( 'projecttheme_is_kinetic_landing' ) && projecttheme_is_kinetic_landing();

	$fonts = $is_landing
		? array(
			'bodoni-moda-v28-latin-900italic.woff2',
			'bodoni-moda-v28-latin-regular.woff2',
			'bodoni-moda-v28-latin-500.woff2',
			'inter-v20-latin-regular.woff2',
		)
		: array(
			'bodoni-moda-v28-latin-700.woff2',
			'inter-v20-latin-regular.woff2',
			'inter-v20-latin-500.woff2',
		);

	foreach ( $fonts as $font_file ) {
		if ( file_exists( $theme_path . '/assets/fonts/' . $font_file ) ) {
			echo '<link rel="preload" href="' . esc_url( $theme_uri . '/assets/fonts/' . $font_file ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
	}

	if ( $is_landing ) {
		return;
	}

	$first  = projecttheme_get_first_module_layout();
	$layout = $first['layout'];

	if ( 'submit_cover' === $layout ) {
		$submit_page_id = function_exists( 'projecttheme_get_submit_page_id' ) ? projecttheme_get_submit_page_id() : 0;
		$featured_id    = ( $submit_page_id > 0 && has_post_thumbnail( $submit_page_id ) ) ? (int) get_post_thumbnail_id( $submit_page_id ) : 0;
		if ( $featured_id > 0 ) {
			$img_url    = wp_get_attachment_image_url( $featured_id, 'full' );
			$img_srcset = wp_get_attachment_image_srcset( $featured_id, 'full' );
			if ( $img_url ) {
				echo '<link rel="preload" href="' . esc_url( $img_url ) . '" as="image" fetchpriority="high"';
				if ( $img_srcset ) {
					echo ' imagesrcset="' . esc_attr( $img_srcset ) . '" imagesizes="100vw"';
				}
				echo '>' . "\n";
			}
			return;
		}

		$cover_path = $theme_path . '/assets/images/submit-cover.jpg';
		if ( file_exists( $cover_path ) ) {
			$cover_url = $theme_uri . '/assets/images/submit-cover.jpg?v=' . filemtime( $cover_path );
			echo '<link rel="preload" href="' . esc_url( $cover_url ) . '" as="image" fetchpriority="high">' . "\n";
		}
		return;
	}

	if ( in_array( $layout, array( 'main_pages_desktop', 'home_desktop', 'workshops', 'open_atelier' ), true ) ) {
		$image_id = ! empty( $first['module']['background_image'] ) ? (int) $first['module']['background_image'] : 0;
		if ( $image_id > 0 ) {
			$img_url    = wp_get_attachment_image_url( $image_id, 'full' );
			$img_srcset = wp_get_attachment_image_srcset( $image_id, 'full' );
			if ( $img_url ) {
				echo '<link rel="preload" href="' . esc_url( $img_url ) . '" as="image" fetchpriority="high"';
				if ( $img_srcset ) {
					echo ' imagesrcset="' . esc_attr( $img_srcset ) . '" imagesizes="100vw"';
				}
				echo '>' . "\n";
			}
		}
	}
}
add_action( 'wp_head', 'projecttheme_preload_critical_assets', 1 );

/**
 * Enqueue all theme CSS files directly in parallel (eliminating the theme.css @import waterfall)
 * and the theme's ES module JS.
 */
function projecttheme_enqueue_assets() {
	if ( function_exists( 'projecttheme_is_kinetic_landing' ) && projecttheme_is_kinetic_landing() ) {
		return;
	}

	$theme_path = get_template_directory();
	$theme_uri  = get_template_directory_uri();

	$bootstrap_css = $theme_path . '/assets/css/bootstrap.min.css';
	$bootstrap_js  = $theme_path . '/assets/js/bootstrap.bundle.min.js';
	$theme_js      = $theme_path . '/assets/js/main.js';
	$theme_scripts = glob( $theme_path . '/assets/js/*.js' );
	$js_version    = $theme_js && file_exists( $theme_js ) ? filemtime( $theme_js ) : null;

	if ( $theme_scripts ) {
		$js_version = max( array_map( 'filemtime', $theme_scripts ) );
	}

	wp_enqueue_style(
		'projecttheme-bootstrap-style',
		$theme_uri . '/assets/css/bootstrap.min.css',
		array(),
		file_exists( $bootstrap_css ) ? filemtime( $bootstrap_css ) : null
	);

	// Direct parallel <link> tags in exact cascade order (replaces 11 chained @imports in theme.css)
	$css_files = array(
		'constants',
		'base',
		'typography',
		'header',
		'menu',
		'footer',
		'forms',
		'components',
		'pages',
		'mobile',
		'brushstrokes',
	);

	$prev_handle = 'projecttheme-bootstrap-style';
	foreach ( $css_files as $index => $slug ) {
		$file_path = $theme_path . '/assets/css/' . $slug . '.css';
		if ( ! file_exists( $file_path ) ) {
			continue;
		}
		// Keep final handle name 'projecttheme-theme' so dependent styles (e.g. submit.css) stay ordered after brushstrokes.css
		$handle = ( $index === count( $css_files ) - 1 ) ? 'projecttheme-theme' : 'projecttheme-' . $slug;
		wp_enqueue_style(
			$handle,
			$theme_uri . '/assets/css/' . $slug . '.css',
			array( $prev_handle ),
			filemtime( $file_path )
		);
		$prev_handle = $handle;
	}

	wp_enqueue_script(
		'projecttheme-bootstrap-script',
		$theme_uri . '/assets/js/bootstrap.bundle.min.js',
		array(),
		file_exists( $bootstrap_js ) ? filemtime( $bootstrap_js ) : null,
		true
	);

	wp_register_script(
		'projecttheme-main',
		$theme_uri . '/assets/js/main.js',
		array( 'projecttheme-bootstrap-script' ),
		$js_version,
		true
	);

	wp_localize_script(
		'projecttheme-main',
		'siteVars',
		array(
			// 'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		)
	);

	wp_enqueue_script( 'projecttheme-main' );
}
add_action( 'wp_enqueue_scripts', 'projecttheme_enqueue_assets', 10 );

function projecttheme_main_script_as_module( $tag, $handle, $src ) {
	if ( 'projecttheme-main' !== $handle ) {
		return $tag;
	}

	return '<script type="module" src="' . esc_url( $src ) . '"></script>';
}
add_filter( 'script_loader_tag', 'projecttheme_main_script_as_module', 10, 3 );

function cleaning_wordpress() {
	// removing all WP css files enqueued by default
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-block-style' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'cleaning_wordpress', 100 );
