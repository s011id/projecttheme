<?php
/**
 * Non-destructive routing, navigation injection, and asset loading for the
 * /submit/ Artwork Critique page without modifying any WordPress DB menus or pages.
 */

if (!function_exists('projecttheme_is_submit_route')) {
  function projecttheme_is_submit_route(): bool {
    return (bool) get_query_var('ratelier_submit');
  }
}

add_filter('query_vars', function (array $vars): array {
  $vars[] = 'ratelier_submit';
  return $vars;
});

add_action('init', function (): void {
  add_rewrite_rule('^submit/?$', 'index.php?ratelier_submit=1', 'top');

  if (get_option('projecttheme_submit_rewrite_ver') !== '1') {
    flush_rewrite_rules(false);
    update_option('projecttheme_submit_rewrite_ver', '1', false);
  }
}, 20);

add_action('parse_query', function (WP_Query $query): void {
  if (!$query->is_main_query() || !$query->get('ratelier_submit')) {
    return;
  }

  $query->is_home       = false;
  $query->is_front_page = false;
  $query->is_archive    = false;
  $query->is_404        = false;
  $query->is_page       = false;
  $query->is_singular   = false;
}, 1);

add_action('template_redirect', function (): void {
  if (!projecttheme_is_submit_route()) {
    return;
  }

  global $wp_query;
  if ($wp_query instanceof WP_Query) {
    $wp_query->is_home       = false;
    $wp_query->is_front_page = false;
    $wp_query->is_404        = false;
    $wp_query->is_page       = false;
    $wp_query->is_singular   = false;
  }

  status_header(200);
}, 1);

add_filter('redirect_canonical', function ($redirect_url) {
  if (projecttheme_is_submit_route()) {
    return false;
  }

  return $redirect_url;
}, 10, 1);

add_filter('pre_get_document_title', function (string $title): string {
  if (projecttheme_is_submit_route()) {
    return 'Submit Artwork | Ratelier';
  }

  return $title;
}, 20);

add_filter('body_class', function (array $classes): array {
  if (!projecttheme_is_submit_route()) {
    return $classes;
  }

  $classes = array_values(array_diff($classes, ['home', 'front-page', 'blog', 'error404']));
  $classes[] = 'page';
  $classes[] = 'page-submit';
  $classes[] = 'ratelier-submit-page';

  return array_unique($classes);
}, 20);

add_filter('template_include', function (string $template): string {
  if (projecttheme_is_submit_route()) {
    $submit_template = locate_template('template-parts/page-submit.php');
    if ($submit_template) {
      return $submit_template;
    }
  }

  return $template;
}, 99);

add_action('wp_enqueue_scripts', function (): void {
  if (!projecttheme_is_submit_route()) {
    return;
  }

  $theme_path = get_template_directory();
  $theme_uri  = get_template_directory_uri();
  $css_path   = $theme_path . '/assets/css/submit.css';

  wp_enqueue_style(
    'projecttheme-submit',
    $theme_uri . '/assets/css/submit.css',
    array('projecttheme-theme'),
    file_exists($css_path) ? filemtime($css_path) : null
  );
}, 20);

add_filter('wp_nav_menu_items', function (string $items, $args): string {
  $theme_location = isset($args->theme_location) ? (string) $args->theme_location : '';
  $menu_id        = isset($args->menu_id) ? (string) $args->menu_id : '';

  $is_main_menu   = ($theme_location === 'menu-main' || $menu_id === 'menu-main');
  $is_footer_menu = ($menu_id === 'menu-footer');

  if (!$is_main_menu && !$is_footer_menu) {
    return $items;
  }

  if (preg_match('#href=["\'][^"\']*/submit/?["\']#i', $items)) {
    return $items;
  }

  $is_active = projecttheme_is_submit_route();
  $classes   = 'menu-item menu-item-type-custom menu-item-object-custom menu-item-submit';
  if ($is_active) {
    $classes .= ' current-menu-item current_page_item';
  }

  $aria_current = $is_active ? ' aria-current="page"' : '';
  $submit_item  = sprintf(
    '<li class="%s"><a href="%s"%s>%s</a></li>',
    esc_attr($classes),
    esc_url(home_url('/submit/')),
    $aria_current,
    esc_html__('Submit', 'projecttheme')
  );

  $count   = 0;
  $updated = preg_replace(
    '/(<li\b[^>]*>\s*<a\b[^>]*href=["\'][^"\']*\/about\/?["\'][^>]*>)/i',
    $submit_item . '$1',
    $items,
    1,
    $count
  );

  if ($count > 0 && is_string($updated)) {
    return $updated;
  }

  $updated = preg_replace(
    '/(<li\b[^>]*>\s*<a\b[^>]*>\s*About\s*<\/a>)/i',
    $submit_item . '$1',
    $items,
    1,
    $count
  );

  if ($count > 0 && is_string($updated)) {
    return $updated;
  }

  return $items . $submit_item;
}, 15, 2);
