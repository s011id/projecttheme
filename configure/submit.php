<?php
/**
 * Editable WordPress Page setup, meta fields, routing fallback, navigation injection,
 * and asset loading for the /submit/ Artwork Critique page.
 */

if (!function_exists('projecttheme_get_submit_page_id')) {
  function projecttheme_get_submit_page_id(): int {
    if (function_exists('is_page') && (is_page('submit') || is_page_template('page-submit.php'))) {
      $queried_id = (int) get_queried_object_id();
      if ($queried_id > 0) {
        return $queried_id;
      }
    }

    $page = get_page_by_path('submit', OBJECT, 'page');
    if ($page instanceof WP_Post && $page->post_status !== 'trash') {
      return (int) $page->ID;
    }

    return 0;
  }
}

if (!function_exists('projecttheme_is_submit_route')) {
  function projecttheme_is_submit_route(): bool {
    if (function_exists('is_page') && (is_page('submit') || is_page_template('page-submit.php'))) {
      return true;
    }

    return (bool) get_query_var('ratelier_submit');
  }
}

if (!function_exists('projecttheme_submit_defaults')) {
  function projecttheme_submit_defaults(): array {
    return [
      'cover_title'     => 'Ready to share your piece?',
      'cover_subtitle'  => 'RATELIER. STUDIO CRITIQUE',
      'cover_summary'   => 'Send a photo of your painting to get honest feedback on brushwork, values, and composition from our founders and fellow studio artists.',
      'intro_statement' => 'Share your painting for studio critique from our founders and peers. Upload a clear photo of your work, add a few notes about what you are working on, and get honest feedback on your technique and composition.',
      'intro_warning'   => 'Please note: this upload form is part of a student web design project at FH JOANNEUM. When you select and submit an image here, it is only previewed locally in your browser. No files, photos, or personal details are sent to a server or stored anywhere.',
      'tags'            => "Oil Painting\nWatercolor\nChiaroscuro & Light\nLife Drawing & Anatomy\nOpen Atelier Study",
      'demo_note'       => 'Academic demo for FH JOANNEUM. Submissions stay in your browser and are not sent to a server.',
      'confirm_notice'  => 'This is an academic project for FH JOANNEUM. Your image preview and form entries stay local in your browser and are never uploaded or stored on a server.',
    ];
  }
}

if (!function_exists('projecttheme_get_submitted_page_id')) {
  function projecttheme_get_submitted_page_id(): int {
    if (function_exists('is_page') && (is_page('submitted') || is_page_template('page-submitted.php'))) {
      $queried_id = (int) get_queried_object_id();
      if ($queried_id > 0) {
        return $queried_id;
      }
    }

    $page = get_page_by_path('submitted', OBJECT, 'page');
    if ($page instanceof WP_Post && $page->post_status !== 'trash') {
      return (int) $page->ID;
    }

    return 0;
  }
}

if (!function_exists('projecttheme_is_submitted_route')) {
  function projecttheme_is_submitted_route(): bool {
    if (function_exists('is_page') && (is_page('submitted') || is_page_template('page-submitted.php'))) {
      return true;
    }

    return (bool) get_query_var('ratelier_submitted');
  }
}

if (!function_exists('projecttheme_submitted_defaults')) {
  function projecttheme_submitted_defaults(): array {
    return [
      'caption_label'        => 'Submission received',
      'status_value'         => 'Received for critique',
      'reset_label'          => 'Submit another piece',
      'confirm_notice'       => 'This is an academic project for FH JOANNEUM. Your image preview and form entries stay local in your browser and are never uploaded or stored on a server.',
      'fallback_title'       => 'Evening Light Over Mur',
      'fallback_artist'      => 'Studio Artist',
      'fallback_medium'      => 'Oil Painting',
      'fallback_description' => 'Thank you for sharing your piece with the Ratelier studio. Submit an artwork on the Submit page to preview your own painting here.',
    ];
  }
}

add_filter('query_vars', function (array $vars): array {
  $vars[] = 'ratelier_submit';
  $vars[] = 'ratelier_submitted';
  return $vars;
});

/**
 * Ensure real editable "Submit" (slug: submit) and "Submitted" (slug: submitted)
 * WordPress pages exist once, and route natively to them (with safe virtual fallbacks).
 */
add_action('init', function (): void {
  $submit_page    = get_page_by_path('submit', OBJECT, 'page');
  $submitted_page = get_page_by_path('submitted', OBJECT, 'page');
  $needs_flush    = false;

  if (!($submit_page instanceof WP_Post) && get_option('projecttheme_submit_page_created_v1') !== '1') {
    $new_id = wp_insert_post([
      'post_title'   => 'Submit',
      'post_name'    => 'submit',
      'post_status'  => 'publish',
      'post_type'    => 'page',
      'post_content' => '',
    ]);

    if (!is_wp_error($new_id) && $new_id > 0) {
      update_post_meta($new_id, '_wp_page_template', 'page-submit.php');
      update_option('projecttheme_submit_page_created_v1', '1', false);
      $submit_page = get_post($new_id);
      $needs_flush = true;
    }
  } elseif ($submit_page instanceof WP_Post && $submit_page->post_status === 'publish') {
    if (get_post_meta($submit_page->ID, '_wp_page_template', true) === '') {
      update_post_meta($submit_page->ID, '_wp_page_template', 'page-submit.php');
    }
    if (get_option('projecttheme_submit_page_created_v1') !== '1') {
      update_option('projecttheme_submit_page_created_v1', '1', false);
    }
  }

  if (!($submitted_page instanceof WP_Post) && get_option('projecttheme_submitted_page_created_v1') !== '1') {
    $new_sub_id = wp_insert_post([
      'post_title'   => 'Submitted',
      'post_name'    => 'submitted',
      'post_status'  => 'publish',
      'post_type'    => 'page',
      'post_content' => '',
    ]);

    if (!is_wp_error($new_sub_id) && $new_sub_id > 0) {
      update_post_meta($new_sub_id, '_wp_page_template', 'page-submitted.php');
      update_option('projecttheme_submitted_page_created_v1', '1', false);
      $submitted_page = get_post($new_sub_id);
      $needs_flush    = true;
    }
  } elseif ($submitted_page instanceof WP_Post && $submitted_page->post_status === 'publish') {
    if (get_post_meta($submitted_page->ID, '_wp_page_template', true) === '') {
      update_post_meta($submitted_page->ID, '_wp_page_template', 'page-submitted.php');
    }
    if (get_option('projecttheme_submitted_page_created_v1') !== '1') {
      update_option('projecttheme_submitted_page_created_v1', '1', false);
    }
  }

  $has_published_submit    = ($submit_page instanceof WP_Post && $submit_page->post_status === 'publish');
  $has_published_submitted = ($submitted_page instanceof WP_Post && $submitted_page->post_status === 'publish');

  if (!$has_published_submit) {
    add_rewrite_rule('^submit/?$', 'index.php?ratelier_submit=1', 'top');
  }

  if (!$has_published_submitted) {
    add_rewrite_rule('^submitted/?$', 'index.php?ratelier_submitted=1', 'top');
  }

  if ($needs_flush || get_option('projecttheme_submit_rewrite_ver') !== '3') {
    flush_rewrite_rules(false);
    update_option('projecttheme_submit_rewrite_ver', '3', false);
  }
}, 20);

add_action('parse_query', function (WP_Query $query): void {
  if (!$query->is_main_query() || (!$query->get('ratelier_submit') && !$query->get('ratelier_submitted'))) {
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
  if (!get_query_var('ratelier_submit') && !get_query_var('ratelier_submitted')) {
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
  if (get_query_var('ratelier_submit') || get_query_var('ratelier_submitted')) {
    return false;
  }

  return $redirect_url;
}, 10, 1);

add_filter('pre_get_document_title', function (string $title): string {
  if (projecttheme_is_submit_route()) {
    return 'Submit Artwork | Ratelier';
  }
  if (projecttheme_is_submitted_route()) {
    return 'Submission Received | Ratelier';
  }

  return $title;
}, 20);

add_filter('body_class', function (array $classes): array {
  if (projecttheme_is_submit_route()) {
    $classes = array_values(array_diff($classes, ['home', 'front-page', 'blog', 'error404']));
    $classes[] = 'page';
    $classes[] = 'page-submit';
    $classes[] = 'ratelier-submit-page';
    return array_unique($classes);
  }

  if (projecttheme_is_submitted_route()) {
    $classes = array_values(array_diff($classes, ['home', 'front-page', 'blog', 'error404']));
    $classes[] = 'page';
    $classes[] = 'page-submitted';
    $classes[] = 'ratelier-submitted-page';
    return array_unique($classes);
  }

  return $classes;
}, 20);

add_filter('template_include', function (string $template): string {
  if (projecttheme_is_submit_route()) {
    $submit_template = locate_template('template-parts/page-submit.php');
    if ($submit_template) {
      return $submit_template;
    }
  }

  if (projecttheme_is_submitted_route()) {
    $submitted_template = locate_template('template-parts/page-submitted.php');
    if ($submitted_template) {
      return $submitted_template;
    }
  }

  return $template;
}, 99);

add_action('wp_enqueue_scripts', function (): void {
  if (!projecttheme_is_submit_route() && !projecttheme_is_submitted_route()) {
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

/**
 * Native WordPress Page Editor Meta Box for editing /submit/ directly in WP Admin
 * (Cover text, Intro statement, Upload warning, Medium tags, and Demo notes).
 * Standard WordPress "Featured Image" replaces the cover photo automatically.
 */
add_action('add_meta_boxes_page', function (WP_Post $post): void {
  $tpl = get_post_meta($post->ID, '_wp_page_template', true);
  if ($post->post_name === 'submit' || $tpl === 'page-submit.php') {
    add_meta_box(
      'projecttheme_submit_settings',
      __('Submit Page Content (Ratelier)', 'projecttheme'),
      'projecttheme_render_submit_meta_box',
      'page',
      'normal',
      'high'
    );
  }

  if ($post->post_name === 'submitted' || $tpl === 'page-submitted.php') {
    add_meta_box(
      'projecttheme_submitted_settings',
      __('Submitted Page Content (Ratelier)', 'projecttheme'),
      'projecttheme_render_submitted_meta_box',
      'page',
      'normal',
      'high'
    );
  }
});

function projecttheme_render_submitted_meta_box(WP_Post $post): void {
  wp_nonce_field('projecttheme_save_submitted_meta', 'projecttheme_submitted_meta_nonce');
  $defaults = projecttheme_submitted_defaults();

  $fields = [
    'caption_label'        => ['label' => 'Status Caption (below painting)', 'type' => 'text'],
    'status_value'         => ['label' => 'Status Ledger Value', 'type' => 'text'],
    'reset_label'          => ['label' => 'Return Button Label', 'type' => 'text'],
    'confirm_notice'       => ['label' => 'Academic / Privacy Notice', 'type' => 'textarea', 'rows' => 2],
    'fallback_title'       => ['label' => 'Default Artwork Title (when opening /submitted/ directly)', 'type' => 'text'],
    'fallback_artist'      => ['label' => 'Default Artist Name', 'type' => 'text'],
    'fallback_medium'      => ['label' => 'Default Medium', 'type' => 'text'],
    'fallback_description' => ['label' => 'Default Description (or leave blank to use main Editor text above)', 'type' => 'textarea', 'rows' => 3],
  ];

  echo '<p class="description" style="margin-bottom:14px;">Edit the Submitted confirmation page copy below. Leave any field empty to keep the default Ratelier text. When visitors submit an artwork on <code>/submit/</code>, their own painting and form entries automatically fill this page. To change the default preview painting, set a <strong>Featured Image</strong> in the sidebar.</p>';

  foreach ($fields as $key => $cfg) {
    $meta_key = '_ratelier_submitted_' . $key;
    $value    = get_post_meta($post->ID, $meta_key, true);
    $id       = 'ratelier_submitted_' . $key;

    echo '<p style="margin:0 0 14px;">';
    echo '<label for="' . esc_attr($id) . '" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html($cfg['label']) . '</label>';

    if ($cfg['type'] === 'textarea') {
      echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" rows="' . (int) $cfg['rows'] . '" class="large-text" placeholder="' . esc_attr($defaults[$key]) . '">' . esc_textarea((string) $value) . '</textarea>';
    } else {
      echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" value="' . esc_attr((string) $value) . '" class="large-text" placeholder="' . esc_attr($defaults[$key]) . '">';
    }

    echo '</p>';
  }
}

function projecttheme_render_submit_meta_box(WP_Post $post): void {
  wp_nonce_field('projecttheme_save_submit_meta', 'projecttheme_submit_meta_nonce');
  $defaults = projecttheme_submit_defaults();

  $fields = [
    'cover_title'     => ['label' => 'Cover Headline', 'type' => 'text'],
    'cover_subtitle'  => ['label' => 'Cover Subtitle (Left of Line)', 'type' => 'text'],
    'cover_summary'   => ['label' => 'Cover Summary (Right of Line)', 'type' => 'textarea', 'rows' => 2],
    'intro_statement' => ['label' => 'Subpage 2 Intro Statement (or leave blank to use main Editor text above)', 'type' => 'textarea', 'rows' => 3],
    'intro_warning'   => ['label' => 'Subpage 2 Upload / Simulation Warning', 'type' => 'textarea', 'rows' => 3],
    'tags'            => ['label' => 'Medium Tags Dropdown (one per line)', 'type' => 'textarea', 'rows' => 5],
    'demo_note'       => ['label' => 'Form Demo Note (under Submit Artwork button)', 'type' => 'text'],
    'confirm_notice'  => ['label' => 'Submitted View Notice', 'type' => 'textarea', 'rows' => 2],
  ];

  echo '<p class="description" style="margin-bottom:14px;">Edit the Submit Artwork page copy below. Leave any field empty to keep the default Ratelier text. To change the cover painting, set a <strong>Featured Image</strong> in the sidebar.</p>';

  foreach ($fields as $key => $cfg) {
    $meta_key = '_ratelier_submit_' . $key;
    $value    = get_post_meta($post->ID, $meta_key, true);
    $id       = 'ratelier_submit_' . $key;

    echo '<p style="margin:0 0 14px;">';
    echo '<label for="' . esc_attr($id) . '" style="display:block;font-weight:600;margin-bottom:4px;">' . esc_html($cfg['label']) . '</label>';

    if ($cfg['type'] === 'textarea') {
      echo '<textarea id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" rows="' . (int) $cfg['rows'] . '" class="large-text" placeholder="' . esc_attr($defaults[$key]) . '">' . esc_textarea((string) $value) . '</textarea>';
    } else {
      echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($id) . '" value="' . esc_attr((string) $value) . '" class="large-text" placeholder="' . esc_attr($defaults[$key]) . '">';
    }

    echo '</p>';
  }
}

add_action('save_post_page', function (int $post_id): void {
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }

  if (!current_user_can('edit_page', $post_id)) {
    return;
  }

  if (
    isset($_POST['projecttheme_submit_meta_nonce']) &&
    wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['projecttheme_submit_meta_nonce'])), 'projecttheme_save_submit_meta')
  ) {
    $defaults = projecttheme_submit_defaults();
    foreach (array_keys($defaults) as $key) {
      $field_name = 'ratelier_submit_' . $key;
      if (!isset($_POST[$field_name])) {
        continue;
      }

      $raw   = wp_unslash($_POST[$field_name]);
      $clean = in_array($key, ['cover_summary', 'intro_statement', 'intro_warning', 'tags', 'confirm_notice'], true)
        ? sanitize_textarea_field($raw)
        : sanitize_text_field($raw);

      if ($clean === '') {
        delete_post_meta($post_id, '_ratelier_submit_' . $key);
      } else {
        update_post_meta($post_id, '_ratelier_submit_' . $key, $clean);
      }
    }
  }

  if (
    isset($_POST['projecttheme_submitted_meta_nonce']) &&
    wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['projecttheme_submitted_meta_nonce'])), 'projecttheme_save_submitted_meta')
  ) {
    $sub_defaults = projecttheme_submitted_defaults();
    foreach (array_keys($sub_defaults) as $key) {
      $field_name = 'ratelier_submitted_' . $key;
      if (!isset($_POST[$field_name])) {
        continue;
      }

      $raw   = wp_unslash($_POST[$field_name]);
      $clean = in_array($key, ['confirm_notice', 'fallback_description'], true)
        ? sanitize_textarea_field($raw)
        : sanitize_text_field($raw);

      if ($clean === '') {
        delete_post_meta($post_id, '_ratelier_submitted_' . $key);
      } else {
        update_post_meta($post_id, '_ratelier_submitted_' . $key, $clean);
      }
    }
  }
});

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

  $is_active = projecttheme_is_submit_route() || projecttheme_is_submitted_route();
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
