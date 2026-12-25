<?php
/**
 * Isolated routing and asset loading for the kinetic editorial landing page (/)
 * and the /ratelier/ route serving the existing Home page (page_on_front)
 * without altering any existing pages, templates, CSS, or JS.
 */

if (!function_exists('projecttheme_is_ratelier_home_route')) {
  function projecttheme_is_ratelier_home_route(): bool {
    return (bool) get_query_var('ratelier_home');
  }
}

if (!function_exists('projecttheme_is_kinetic_landing')) {
  function projecttheme_is_kinetic_landing(): bool {
    return is_front_page() && !projecttheme_is_ratelier_home_route();
  }
}

add_filter('query_vars', function (array $vars): array {
  $vars[] = 'ratelier_home';
  return $vars;
});

add_action('init', function (): void {
  add_rewrite_rule('^ratelier/?$', 'index.php?ratelier_home=1', 'top');

  if (get_option('projecttheme_landing_rewrite_ver') !== '1') {
    flush_rewrite_rules(false);
    update_option('projecttheme_landing_rewrite_ver', '1', false);
  }
}, 20);

add_filter('request', function (array $query_vars): array {
  if (!empty($query_vars['ratelier_home'])) {
    $front_id = (int) get_option('page_on_front');
    if ($front_id <= 0) {
      $front_id = 123;
    }

    unset($query_vars['pagename'], $query_vars['name']);
    $query_vars['page_id'] = $front_id;
    $query_vars['ratelier_home'] = '1';
  }

  return $query_vars;
}, 1);

add_filter('redirect_canonical', function ($redirect_url) {
  if (projecttheme_is_ratelier_home_route()) {
    return false;
  }

  return $redirect_url;
}, 10, 1);

add_filter('template_include', function (string $template): string {
  if (projecttheme_is_ratelier_home_route()) {
    $page_template = locate_template('page.php');
    if ($page_template) {
      return $page_template;
    }
  }

  return $template;
}, 99);

add_action('wp_enqueue_scripts', function (): void {
  if (!projecttheme_is_kinetic_landing()) {
    return;
  }

  wp_dequeue_style('projecttheme-bootstrap-style');
  wp_dequeue_style('projecttheme-theme');
  wp_dequeue_script('projecttheme-bootstrap-script');
  wp_dequeue_script('projecttheme-main');

  $theme_path = get_template_directory();
  $theme_uri  = get_template_directory_uri();

  $css_path = $theme_path . '/assets/css/landing.css';
  $js_path  = $theme_path . '/assets/js/landing.js';

  wp_enqueue_style(
    'projecttheme-landing',
    $theme_uri . '/assets/css/landing.css',
    array(),
    file_exists($css_path) ? filemtime($css_path) : null
  );

  wp_enqueue_script(
    'projecttheme-landing',
    $theme_uri . '/assets/js/landing.js',
    array(),
    file_exists($js_path) ? filemtime($js_path) : null,
    true
  );
}, 20);
