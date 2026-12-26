<?php
/**
 * Standalone kinetic editorial starting/landing page (/).
 * /ratelier/ bypasses this template via configure/landing.php and renders page.php untouched.
 */
if (function_exists('projecttheme_is_ratelier_home_route') && projecttheme_is_ratelier_home_route()) {
  $page_template = locate_template('page.php');
  if ($page_template) {
    require $page_template;
    return;
  }
}

$theme_uri  = get_template_directory_uri();
$theme_path = get_template_directory();
$logo_url   = $theme_uri . '/assets/images/logo.svg';

$hover_base_uri  = $theme_uri . '/assets/images/landing-hover/';
$hover_base_path = $theme_path . '/assets/images/landing-hover/';

$get_hover_asset = static function (string $filename, string $fallback_url, int $default_w = 1600, int $default_h = 360) use ($hover_base_uri, $hover_base_path): array {
  $path = $hover_base_path . $filename;
  if (file_exists($path)) {
    $dims = @getimagesize($path);
    $w = is_array($dims) && !empty($dims[0]) ? (int) $dims[0] : $default_w;
    $h = is_array($dims) && !empty($dims[1]) ? (int) $dims[1] : $default_h;
    return [
      'src' => $hover_base_uri . $filename . '?v=' . filemtime($path),
      'w'   => $w,
      'h'   => $h,
    ];
  }

  return [
    'src' => $fallback_url,
    'w'   => $default_w,
    'h'   => $default_h,
  ];
};

$upload = wp_upload_dir();
$upload_base = trailingslashit($upload['baseurl']) . '2026/11/';

$hover_ratelier     = $get_hover_asset('hover-ratelier.webp', $upload_base . 'birmingham-museums-trust-HEEvYhNzpEo-unsplash-scaled.jpg', 1600, 360);
$hover_workshops    = $get_hover_asset('hover-workshops.webp', $upload_base . 'birmingham-museums-trust-RRn7VvZCbas-unsplash-scaled.jpg', 1600, 360);
$hover_open_atelier = $get_hover_asset('hover-open-atelier.webp', $upload_base . 'vitaly-gariev-u1468c4O6C0-unsplash-scaled.jpg', 1600, 360);
$hover_submit       = $get_hover_asset('hover-submit.jpg', $theme_uri . '/assets/images/submit-cover.jpg', 1600, 360);

$brush_base_uri     = $theme_uri . '/assets/images/brushstrokes/';
$hover_about_maxina = $get_hover_asset('hover-about-maxina.webp', $brush_base_uri . 'r6-about-maxina.png', 1000, 2712);
$hover_about_max    = $get_hover_asset('hover-about-max.webp', $brush_base_uri . 'r6-about-max.png', 1000, 1951);

$rows = [
  [
    'slug'      => 'ratelier',
    'label'     => 'Ratelier',
    'url'       => home_url('/ratelier/'),
    'direction' => -1,
    'speed'     => 44,
    'init_px'   => 90,
    'bg_type'   => 'photo',
    'bg_asset'  => $hover_ratelier,
    'items'     => [
      ['text' => 'Ratelier',          'is_page' => true],
      ['text' => 'The Masterclass',   'is_page' => false],
      ['text' => 'Ratelier',          'is_page' => true],
      ['text' => 'Your Blank Canvas', 'is_page' => false],
      ['text' => 'Ratelier',          'is_page' => true],
      ['text' => 'Collective Vision', 'is_page' => false],
      ['text' => 'Ratelier',          'is_page' => true],
      ['text' => 'Alpine Light',      'is_page' => false],
      ['text' => 'Ratelier',          'is_page' => true],
      ['text' => 'Midnight Flora',    'is_page' => false],
    ],
  ],
  [
    'slug'      => 'workshops',
    'label'     => 'Workshops',
    'url'       => home_url('/workshops/'),
    'direction' => 1,
    'speed'     => 38,
    'init_px'   => 420,
    'bg_type'   => 'photo',
    'bg_asset'  => $hover_workshops,
    'items'     => [
      ['text' => 'Workshops',                        'is_page' => true],
      ['text' => 'Foundations in Oil',               'is_page' => false],
      ['text' => 'Workshops',                        'is_page' => true],
      ['text' => 'Chiaroscuro & Light Control',      'is_page' => false],
      ['text' => 'Workshops',                        'is_page' => true],
      ['text' => 'Watercolor & Layering Techniques', 'is_page' => false],
      ['text' => 'Workshops',                        'is_page' => true],
      ['text' => 'Life Drawing & Anatomy',           'is_page' => false],
    ],
  ],
  [
    'slug'      => 'open-atelier',
    'label'     => 'Open Atelier',
    'url'       => home_url('/open-atelier/'),
    'direction' => -1,
    'speed'     => 48,
    'init_px'   => 260,
    'bg_type'   => 'photo',
    'bg_asset'  => $hover_open_atelier,
    'items'     => [
      ['text' => 'Open Atelier',      'is_page' => true],
      ['text' => 'The Process',       'is_page' => false],
      ['text' => 'Open Atelier',      'is_page' => true],
      ['text' => 'The Access Tiers',  'is_page' => false],
      ['text' => 'Open Atelier',      'is_page' => true],
      ['text' => 'Day Pass',          'is_page' => false],
      ['text' => 'Open Atelier',      'is_page' => true],
      ['text' => 'Monthly Residency', 'is_page' => false],
    ],
  ],
  [
    'slug'      => 'submit',
    'label'     => 'Submit',
    'url'       => home_url('/submit/'),
    'direction' => 1,
    'speed'     => 40,
    'init_px'   => 510,
    'bg_type'   => 'photo',
    'bg_asset'  => $hover_submit,
    'items'     => [
      ['text' => 'Submit',          'is_page' => true],
      ['text' => 'Ready to Share',  'is_page' => false],
      ['text' => 'Submit',          'is_page' => true],
      ['text' => 'Studio Critique', 'is_page' => false],
      ['text' => 'Submit',          'is_page' => true],
      ['text' => 'Upload Artwork',  'is_page' => false],
      ['text' => 'Submit',          'is_page' => true],
      ['text' => 'Art Details',     'is_page' => false],
    ],
  ],
  [
    'slug'      => 'about',
    'label'     => 'About',
    'url'       => home_url('/about/'),
    'direction' => -1,
    'speed'     => 36,
    'init_px'   => 180,
    'bg_type'   => 'brushes',
    'brushes'   => [
      ['asset' => $hover_about_maxina, 'cls' => 'landing__row-brush--maxina'],
      ['asset' => $hover_about_max,    'cls' => 'landing__row-brush--max'],
    ],
    'items'     => [
      ['text' => 'About',             'is_page' => true],
      ['text' => 'So, Who Are We?',   'is_page' => false],
      ['text' => 'About',             'is_page' => true],
      ['text' => 'Maxina Musterfrau', 'is_page' => false],
      ['text' => 'About',             'is_page' => true],
      ['text' => 'Max Mustermann',    'is_page' => false],
      ['text' => 'About',             'is_page' => true],
      ['text' => 'About Us',          'is_page' => false],
    ],
  ],
];

$render_group = static function (array $items, bool $is_clone): void {
  echo '<span class="landing__group"' . ($is_clone ? ' aria-hidden="true"' : '') . '>';
  foreach ($items as $item) {
    $cls = $item['is_page'] ? 'landing__page-name' : 'landing__subpage';

    echo '<span class="landing__item">';
    echo '<span class="' . esc_attr($cls) . '">' . esc_html($item['text']) . '</span>';
    echo '<span class="landing__comma" aria-hidden="true">,</span>';
    echo '</span>';
  }
  echo '</span>';
};
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class('landing-body'); ?>>
<?php wp_body_open(); ?>
<div class="landing-page">
  <header class="landing__hero">
    <a class="landing__brand" href="<?php echo esc_url(home_url('/ratelier/')); ?>" aria-label="<?php esc_attr_e('Enter Ratelier', 'projecttheme'); ?>">
      <img
        class="landing__logo"
        src="<?php echo esc_url($logo_url); ?>"
        alt=""
        width="100"
        height="41"
        decoding="async"
        draggable="false"
      >
      <h1 class="landing__wordmark">RATELIER</h1>
    </a>
    <p class="landing__tagline">We don’t generate art. We create it.</p>
    <p class="landing__touch-hint">Tap a row to explore</p>
  </header>

  <main id="main" class="landing__main">
    <nav class="landing__rows" aria-label="<?php esc_attr_e('Primary pages', 'projecttheme'); ?>">
      <?php foreach ($rows as $row) : ?>
        <a
          class="landing__row landing__row--<?php echo esc_attr($row['slug']); ?>"
          href="<?php echo esc_url($row['url']); ?>"
          aria-label="<?php echo esc_attr($row['label']); ?>"
          data-direction="<?php echo esc_attr((string) $row['direction']); ?>"
          data-speed="<?php echo esc_attr((string) $row['speed']); ?>"
          data-init-px="<?php echo esc_attr((string) $row['init_px']); ?>"
        >
          <span class="landing__row-bg landing__row-bg--<?php echo esc_attr($row['slug']); ?>" aria-hidden="true">
            <?php if ($row['bg_type'] === 'photo') : ?>
              <img
                class="landing__row-bg-image"
                data-hover-src="<?php echo esc_url($row['bg_asset']['src']); ?>"
                width="<?php echo (int) $row['bg_asset']['w']; ?>"
                height="<?php echo (int) $row['bg_asset']['h']; ?>"
                alt=""
                decoding="async"
                draggable="false"
              >
            <?php else : ?>
              <?php foreach ($row['brushes'] as $brush) : ?>
                <img
                  class="landing__row-brush <?php echo esc_attr($brush['cls']); ?>"
                  data-hover-src="<?php echo esc_url($brush['asset']['src']); ?>"
                  width="<?php echo (int) $brush['asset']['w']; ?>"
                  height="<?php echo (int) $brush['asset']['h']; ?>"
                  alt=""
                  decoding="async"
                  draggable="false"
                >
              <?php endforeach; ?>
            <?php endif; ?>
          </span>
          <span class="landing__track" style="transform: translate3d(-<?php echo (int) $row['init_px']; ?>px, 0, 0);">
            <?php
            $render_group($row['items'], false);
            $render_group($row['items'], true);
            ?>
          </span>
        </a>
      <?php endforeach; ?>
    </nav>
  </main>

  <footer class="landing__footer">
    <p class="landing__disclaimer">An academic design project for “Web Design &amp; Development” at FH JOANNEUM. Ratelier is a fictional studio, no actual bookings or payments are processed.</p>
    <p class="landing__credit">Made by Igor Recentes.</p>
  </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
