<?php
/**
 * Template: Submitted Artwork Confirmation Spread (/submitted/)
 * Editable via WP Admin -> Pages -> Submitted (Featured Image + Submitted Page Content meta box).
 * Automatically hydrates with the visitor's just-submitted artwork from sessionStorage when redirected from /submit/.
 */
get_header();

$theme_path = get_template_directory();
$theme_uri  = get_template_directory_uri();
$page_id    = function_exists('projecttheme_get_submitted_page_id') ? projecttheme_get_submitted_page_id() : 0;
$defaults   = function_exists('projecttheme_submitted_defaults') ? projecttheme_submitted_defaults() : [
  'caption_label'        => 'Submission received',
  'status_value'         => 'Received for critique',
  'reset_label'          => 'Submit another piece',
  'confirm_notice'       => 'This is an academic project for FH JOANNEUM. Your image preview and form entries stay local in your browser and are never uploaded or stored on a server.',
  'fallback_title'       => 'Evening Light Over Mur',
  'fallback_artist'      => 'Studio Artist',
  'fallback_medium'      => 'Oil Painting',
  'fallback_description' => 'Thank you for sharing your piece with the Ratelier studio. Submit an artwork on the Submit page to preview your own painting here.',
];

$get_submitted_text = static function (string $key) use ($page_id, $defaults): string {
  if ($page_id > 0) {
    $val = trim((string) get_post_meta($page_id, '_ratelier_submitted_' . $key, true));
    if ($val !== '') {
      return $val;
    }
  }
  return (string) ($defaults[$key] ?? '');
};

$caption_label   = $get_submitted_text('caption_label');
$status_value    = $get_submitted_text('status_value');
$reset_label     = $get_submitted_text('reset_label');
$confirm_notice  = $get_submitted_text('confirm_notice');
$fallback_title  = $get_submitted_text('fallback_title');
$fallback_artist = $get_submitted_text('fallback_artist');
$fallback_medium = $get_submitted_text('fallback_medium');

$fallback_description = '';
if ($page_id > 0) {
  $meta_desc = trim((string) get_post_meta($page_id, '_ratelier_submitted_fallback_description', true));
  if ($meta_desc !== '') {
    $fallback_description = $meta_desc;
  } else {
    $editor_text = trim(wp_strip_all_tags((string) get_post_field('post_content', $page_id)));
    if ($editor_text !== '') {
      $fallback_description = $editor_text;
    }
  }
}
if ($fallback_description === '') {
  $fallback_description = (string) $defaults['fallback_description'];
}

$featured_id    = ($page_id > 0 && has_post_thumbnail($page_id)) ? (int) get_post_thumbnail_id($page_id) : 0;
$fallback_img   = '';
if ($featured_id > 0) {
  $fallback_img = (string) wp_get_attachment_image_url($featured_id, 'large');
}
if ($fallback_img === '') {
  $cover_path   = $theme_path . '/assets/images/submit-cover.jpg';
  $fallback_img = $theme_uri . '/assets/images/submit-cover.jpg' . (file_exists($cover_path) ? '?v=' . filemtime($cover_path) : '');
}

$today_formatted = wp_date('d.m.Y');
$submit_url      = home_url('/submit/');
?>
<main id="main" class="site-main">
  <section
    id="ratelier-submitted-view"
    class="submitted-page"
    aria-labelledby="submitted-artwork-title"
    data-submit-url="<?php echo esc_url($submit_url); ?>"
  >
    <div class="submit-page__inner">
      <div class="submit-confirmation submit-confirmation--standalone">
        <div class="submit-confirmation__spread">
          <figure class="submit-confirmation__plate">
            <div class="submit-confirmation__mat">
              <img
                id="submitted-preview-image"
                class="submit-confirmation__image"
                src="<?php echo esc_url($fallback_img); ?>"
                alt="<?php echo esc_attr($fallback_title); ?>"
                decoding="sync"
              >
            </div>
            <figcaption class="submit-confirmation__caption">
              <span class="submit-confirmation__caption-label"><?php echo esc_html($caption_label); ?></span>
              <span id="submitted-date" class="submit-confirmation__caption-date"><?php echo esc_html($today_formatted); ?></span>
            </figcaption>
          </figure>

          <div class="submit-confirmation__details">
            <h1 id="submitted-artwork-title" class="submit-confirmation__title"><?php echo esc_html($fallback_title); ?></h1>

            <dl class="submit-confirmation__ledger">
              <div class="submit-confirmation__row">
                <dt>Artist</dt>
                <dd id="submitted-artist-name"><?php echo esc_html($fallback_artist); ?></dd>
              </div>
              <div id="submitted-tag-row" class="submit-confirmation__row"<?php echo $fallback_medium === '' ? ' hidden' : ''; ?>>
                <dt>Medium</dt>
                <dd id="submitted-artwork-tag"><?php echo esc_html($fallback_medium); ?></dd>
              </div>
              <div class="submit-confirmation__row">
                <dt>Status</dt>
                <dd><?php echo esc_html($status_value); ?></dd>
              </div>
            </dl>

            <p id="submitted-artwork-description" class="submit-confirmation__description"<?php echo $fallback_description === '' ? ' hidden' : ''; ?>><?php echo nl2br(esc_html($fallback_description)); ?></p>

            <div class="submit-confirmation__actions">
              <a id="submitted-reset-link" href="<?php echo esc_url($submit_url); ?>" class="submit-confirmation__reset">
                <?php echo esc_html($reset_label); ?>
              </a>
              <p class="submit-confirmation__notice"><?php echo esc_html($confirm_notice); ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
