<?php
/**
 * Template: Submit Artwork for Studio Critique (/submit/)
 * 3-subpage editorial cadence:
 *   1. Full-screen dark photo editorial cover (.submit-cover — matches Home, Workshops, Open Atelier)
 *   2. Full-screen Workshops-style editorial intro + local simulation warning (.submit-intro)
 *   3. Interactive 2-column dropzone + critique form & confirmation card (.submit-page)
 */
get_header();

$theme_path = get_template_directory();
$theme_uri  = get_template_directory_uri();
$page_id    = function_exists('projecttheme_get_submit_page_id') ? projecttheme_get_submit_page_id() : 0;
$defaults   = function_exists('projecttheme_submit_defaults') ? projecttheme_submit_defaults() : [
  'cover_title'     => 'Ready to share your piece?',
  'cover_subtitle'  => 'RATELIER. STUDIO CRITIQUE',
  'cover_summary'   => 'Send a photo of your painting to get honest feedback on brushwork, values, and composition from our founders and fellow studio artists.',
  'intro_statement' => 'Share your painting for studio critique from our founders and peers. Upload a clear photo of your work, add a few notes about what you are working on, and get honest feedback on your technique and composition.',
  'intro_warning'   => 'Please note: this upload form is part of a student web design project at FH JOANNEUM. When you select and submit an image here, it is only previewed locally in your browser. No files, photos, or personal details are sent to a server or stored anywhere.',
  'tags'            => "Oil Painting\nWatercolor\nChiaroscuro & Light\nLife Drawing & Anatomy\nOpen Atelier Study",
  'demo_note'       => 'Academic demo for FH JOANNEUM. Submissions stay in your browser and are not sent to a server.',
  'confirm_notice'  => 'This is an academic project for FH JOANNEUM. Your image preview and form entries stay local in your browser and are never uploaded or stored on a server.',
];

$get_submit_text = static function (string $key) use ($page_id, $defaults): string {
  if ($page_id > 0) {
    $val = trim((string) get_post_meta($page_id, '_ratelier_submit_' . $key, true));
    if ($val !== '') {
      return $val;
    }
  }
  return (string) ($defaults[$key] ?? '');
};

$cover_title     = $get_submit_text('cover_title');
$cover_subtitle  = $get_submit_text('cover_subtitle');
$cover_summary   = $get_submit_text('cover_summary');
$intro_warning   = $get_submit_text('intro_warning');
$demo_note       = $get_submit_text('demo_note');
$confirm_notice  = $get_submit_text('confirm_notice');

$intro_statement = '';
if ($page_id > 0) {
  $meta_intro = trim((string) get_post_meta($page_id, '_ratelier_submit_intro_statement', true));
  if ($meta_intro !== '') {
    $intro_statement = $meta_intro;
  } else {
    $editor_text = trim(wp_strip_all_tags((string) get_post_field('post_content', $page_id)));
    if ($editor_text !== '') {
      $intro_statement = $editor_text;
    }
  }
}
if ($intro_statement === '') {
  $intro_statement = (string) $defaults['intro_statement'];
}

$raw_tags = $get_submit_text('tags');
$tags     = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw_tags))));
if (empty($tags)) {
  $tags = ['Oil Painting', 'Watercolor', 'Chiaroscuro & Light', 'Life Drawing & Anatomy', 'Open Atelier Study'];
}

$featured_id      = ($page_id > 0 && has_post_thumbnail($page_id)) ? (int) get_post_thumbnail_id($page_id) : 0;
$cover_path       = $theme_path . '/assets/images/submit-cover.jpg';
$submit_cover_url = $theme_uri . '/assets/images/submit-cover.jpg' . (file_exists($cover_path) ? '?v=' . filemtime($cover_path) : '');
?>
<main id="main" class="site-main">
  <?php
  if (function_exists('projecttheme_render_page_brush_canvas')) {
    projecttheme_render_page_brush_canvas('submit');
  }
  ?>
  <section class="submit-cover" aria-labelledby="submit-page-title">
    <div class="submit-cover__hero">
      <div class="submit-cover__background" aria-hidden="true">
        <?php if ($featured_id > 0) : ?>
          <?php
          echo wp_get_attachment_image($featured_id, 'full', false, [
            'class'         => 'submit-cover__image',
            'alt'           => '',
            'loading'       => 'eager',
            'decoding'      => 'sync',
            'fetchpriority' => 'high',
          ]);
          ?>
        <?php else : ?>
          <img
            class="submit-cover__image"
            src="<?php echo esc_url($submit_cover_url); ?>"
            alt=""
            loading="eager"
            decoding="sync"
            fetchpriority="high"
          >
        <?php endif; ?>
      </div>

      <div class="submit-cover__content cover-hero__content">
        <h1 id="submit-page-title" class="submit-cover__title"><?php echo nl2br(esc_html($cover_title)); ?></h1>
        <div class="cover-hero__meta">
          <p class="cover-hero__subtitle"><?php echo esc_html($cover_subtitle); ?></p>
          <p class="cover-hero__summary"><?php echo esc_html($cover_summary); ?></p>
        </div>
      </div>
    </div>
  </section>

  <section class="submit-intro" aria-label="<?php esc_attr_e('Submission guidelines', 'projecttheme'); ?>">
    <div class="submit-intro__inner">
      <p class="submit-intro__statement"><?php echo nl2br(esc_html($intro_statement)); ?></p>
      <p class="submit-intro__disclaimer"><?php echo nl2br(esc_html($intro_warning)); ?></p>
    </div>
  </section>

  <section class="submit-page" aria-label="<?php esc_attr_e('Artwork submission form', 'projecttheme'); ?>">
    <div class="submit-page__inner">
      <div id="ratelier-submit-stage" class="submit-page__stage">
        <form id="ratelier-submit-form" class="submit-page__form" data-submitted-url="<?php echo esc_url(home_url('/submitted/')); ?>" novalidate>
          <div class="submit-page__grid">
            <div class="submit-page__upload">
              <input
                type="file"
                id="submit-artwork-file"
                name="artwork"
                class="submit-page__file-input"
                accept="image/jpeg,image/png,image/webp,image/*"
                aria-describedby="submit-upload-hint submit-upload-error"
              >

              <div id="submit-dropzone" class="submit-dropzone" data-state="empty">
                <button
                  type="button"
                  id="submit-upload-trigger"
                  class="submit-dropzone__trigger"
                  aria-describedby="submit-upload-hint submit-upload-error"
                >
                  <span class="submit-dropzone__heading">Upload image</span>
                  <span class="submit-dropzone__subtext">or drop your image here</span>
                  <span id="submit-upload-hint" class="submit-dropzone__meta">JPG, PNG, or WebP (Max 15 MB)</span>
                </button>

                <div id="submit-preview-panel" class="submit-dropzone__preview" hidden>
                  <div class="submit-dropzone__mat">
                    <img
                      id="submit-preview-image"
                      class="submit-dropzone__image"
                      alt="Selected artwork preview"
                    >
                  </div>
                  <div class="submit-dropzone__bar">
                    <span id="submit-preview-filename" class="submit-dropzone__filename"></span>
                    <button type="button" id="submit-change-image" class="submit-dropzone__change">
                      Change image
                    </button>
                  </div>
                </div>
              </div>

              <p id="submit-upload-error" class="submit-field__error" role="alert" aria-live="polite" hidden></p>
            </div>

            <div class="submit-page__form-col">
              <div class="submit-field">
                <label for="submit-name" class="submit-field__label">Name</label>
                <input
                  type="text"
                  id="submit-name"
                  name="artist_name"
                  class="submit-field__input"
                  autocomplete="name"
                  required
                  aria-required="true"
                  aria-describedby="submit-name-error"
                >
                <p id="submit-name-error" class="submit-field__error" role="alert" hidden></p>
              </div>

              <div class="submit-field">
                <label for="submit-email" class="submit-field__label">Email</label>
                <input
                  type="email"
                  id="submit-email"
                  name="artist_email"
                  class="submit-field__input"
                  autocomplete="email"
                  required
                  aria-required="true"
                  aria-describedby="submit-email-error"
                >
                <p id="submit-email-error" class="submit-field__error" role="alert" hidden></p>
              </div>

              <h2 class="submit-form__subhead">Art details</h2>

              <div class="submit-field">
                <label for="submit-title" class="submit-field__label">Title</label>
                <input
                  type="text"
                  id="submit-title"
                  name="artwork_title"
                  class="submit-field__input"
                  required
                  aria-required="true"
                  aria-describedby="submit-title-error"
                >
                <p id="submit-title-error" class="submit-field__error" role="alert" hidden></p>
              </div>

              <div class="submit-field">
                <label for="submit-description" class="submit-field__label">Description</label>
                <textarea
                  id="submit-description"
                  name="artwork_description"
                  class="submit-field__textarea"
                  rows="4"
                ></textarea>
              </div>

              <div class="submit-field">
                <label for="submit-tag" class="submit-field__label">Select Tag</label>
                <div class="submit-select-wrap">
                  <select id="submit-tag" name="artwork_tag" class="submit-field__select">
                    <option value="">Select Tag</option>
                    <?php foreach ($tags as $tag) : ?>
                      <option value="<?php echo esc_attr($tag); ?>"><?php echo esc_html($tag); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="submit-form__actions">
                <button type="submit" class="submit-form__cta">Submit Artwork</button>
                <p class="submit-form__demo-note"><?php echo esc_html($demo_note); ?></p>
              </div>
            </div>
          </div>
        </form>
      </div>

      <section
        id="ratelier-submit-confirmation"
        class="submit-confirmation"
        aria-labelledby="confirm-artwork-title"
        aria-live="polite"
        tabindex="-1"
        hidden
      >
        <div class="submit-confirmation__spread">
          <figure class="submit-confirmation__plate">
            <div class="submit-confirmation__mat">
              <img
                id="confirm-preview-image"
                class="submit-confirmation__image"
                alt=""
              >
            </div>
            <figcaption class="submit-confirmation__caption">
              <span class="submit-confirmation__caption-label">Submission received</span>
              <span id="confirm-submitted-date" class="submit-confirmation__caption-date"></span>
            </figcaption>
          </figure>

          <div class="submit-confirmation__details">
            <h2 id="confirm-artwork-title" class="submit-confirmation__title"></h2>

            <dl class="submit-confirmation__ledger">
              <div class="submit-confirmation__row">
                <dt>Artist</dt>
                <dd id="confirm-artist-name"></dd>
              </div>
              <div id="confirm-tag-row" class="submit-confirmation__row">
                <dt>Medium</dt>
                <dd id="confirm-artwork-tag"></dd>
              </div>
              <div class="submit-confirmation__row">
                <dt>Status</dt>
                <dd>Received for critique</dd>
              </div>
            </dl>

            <p id="confirm-artwork-description" class="submit-confirmation__description" hidden></p>

            <div class="submit-confirmation__actions">
              <button type="button" id="submit-reset-btn" class="submit-confirmation__reset">
                Submit another piece
              </button>
              <p class="submit-confirmation__notice"><?php echo esc_html($confirm_notice); ?></p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </section>
</main>
<?php get_footer(); ?>
