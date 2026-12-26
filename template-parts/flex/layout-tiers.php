<?php
/**
 * Open Atelier access tiers.
 */
$title = get_sub_field('tiers_title');
$image_id = get_sub_field('tiers_image');
$tiers = get_sub_field('tiers_items');

if (!$title) {
  $title = 'The Access Tiers';
}

$default_tiers = [
  [
    'tier_name' => 'DAY PASS',
    'tier_price' => '€15',
    'tier_description' => 'Drop-in access for a single session.',
    'tier_link' => [],
  ],
  [
    'tier_name' => 'MONTHLY RESIDENCY',
    'tier_price' => '€85',
    'tier_description' => 'Unlimited studio access, includes a dedicated storage locker for wet canvases and personal materials.',
    'tier_link' => [],
  ],
];

if (!is_array($tiers) || !$tiers) {
  $tiers = $default_tiers;
}

foreach ($tiers as $index => $tier) {
  if (!is_array($tier)) {
    continue;
  }

  if (isset($default_tiers[$index])) {
    foreach (['tier_name', 'tier_price', 'tier_description'] as $field) {
      if (empty($tier[$field])) {
        $tier[$field] = $default_tiers[$index][$field];
      }
    }
  }

  $tiers[$index] = $tier;
}

foreach ($default_tiers as $index => $default_tier) {
  if (!isset($tiers[$index])) {
    $tiers[$index] = $default_tier;
  }
}

$tiers[0]['tier_name'] = 'DAY PASS';
$tiers[0]['tier_price'] = '€15';
$tiers[1]['tier_name'] = 'MONTHLY RESIDENCY';
$tiers[1]['tier_price'] = '€85';
$sign_in_page = get_page_by_path('sign-in');
$sign_in_url = $sign_in_page ? get_permalink($sign_in_page) : home_url('/sign-in/');
?>
<div class="tiers__layout">
  <?php if ($title) : ?>
    <h2 class="tiers__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php
  $upload = wp_upload_dir();
  $studio_image = trailingslashit($upload['baseurl']) . '2026/11/pexels-cottonbro-3778328-1920x1280.jpg';
  ?>
  <figure class="tiers__image">
    <?php if ($image_id) : ?>
      <?php
      echo wp_get_attachment_image($image_id, 'full', false, [
        'class' => 'tiers__image-element',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    <?php else : ?>
      <img
        class="tiers__image-element"
        src="<?php echo esc_url($studio_image); ?>"
        alt=""
        loading="lazy"
        decoding="async"
      >
    <?php endif; ?>
  </figure>

  <?php if ($tiers) : ?>
    <div class="tiers__list">
      <?php foreach ($tiers as $tier_index => $tier) : ?>
        <?php
        $link = is_array($tier['tier_link']) ? $tier['tier_link'] : [];
        $link_title = !empty($link['title']) ? $link['title'] : '';

        if (!$link_title) {
          $link_title = $tier_index === 0 ? __('Get Day Pass', 'projecttheme') : __('Get Monthly Pass', 'projecttheme');
        }
        ?>
        <article class="tiers__item">
          <?php if (!empty($tier['tier_name']) || !empty($tier['tier_price'])) : ?>
            <h3 class="tiers__item-title">
              <?php if (!empty($tier['tier_name'])) : ?>
                <span><?php echo esc_html($tier['tier_name']); ?></span>
              <?php endif; ?>
              <?php if (!empty($tier['tier_price'])) : ?>
                <span class="tiers__item-meta">
                  <span class="tiers__item-divider" aria-hidden="true">|</span>
                  <span class="tiers__item-price"><?php echo esc_html($tier['tier_price']); ?></span>
                </span>
              <?php endif; ?>
            </h3>
          <?php endif; ?>

          <?php if (!empty($tier['tier_description'])) : ?>
            <p class="tiers__item-description"><?php echo nl2br(esc_html($tier['tier_description'])); ?></p>
          <?php endif; ?>

          <?php if ($link_title) : ?>
            <?php
            $tier_slug = $tier_index === 0 ? 'day-pass' : 'monthly-residency';
            $tier_href = add_query_arg('tier', $tier_slug, $sign_in_url);
            ?>
            <a
              class="tiers__item-link"
              href="<?php echo esc_url($tier_href); ?>"
              target="_self"
            >
              <?php echo esc_html($link_title ?: __('Get Access', 'projecttheme')); ?>
            </a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
