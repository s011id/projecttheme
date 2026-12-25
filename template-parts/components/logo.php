<?php
/**
 * Site logo component.
 *
 */

$logo_url  = get_template_directory_uri() . '/assets/images/logo.svg';
$site_name = get_bloginfo( 'name' );
?>
  <a href="<?php echo esc_url( home_url( '/ratelier/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $site_name ); ?>">
    <img
      class="site-logo"
      src="<?php echo esc_url( $logo_url ); ?>"
      alt="<?php echo esc_attr( $site_name ); ?>"
      width="116"
      height="48"
    >
  </a>
