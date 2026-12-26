<?php
/**
 * Foundations in Oil workshop feature.
 */
$title = get_sub_field('foundations_oil_title');
$description = get_sub_field('foundations_oil_description');
$instructor = get_sub_field('foundations_oil_instructor');
$schedule = get_sub_field('foundations_oil_schedule');
$link = get_sub_field('foundations_oil_link');
$sign_in_page = get_page_by_path('sign-in');
$url = add_query_arg(
  'course',
  'foundations-in-oil',
  $sign_in_page ? get_permalink($sign_in_page) : home_url('/sign-in/')
);
$images = [
  [
    'id' => get_sub_field('foundations_oil_image_one'),
    'class' => 'foundations-oil__artwork--first',
  ],
  [
    'id' => get_sub_field('foundations_oil_image_two'),
    'class' => 'foundations-oil__artwork--second',
  ],
  [
    'id' => get_sub_field('foundations_oil_image_three'),
    'class' => 'foundations-oil__artwork--third',
  ],
];
$link_title = is_array($link) && !empty($link['title']) ? $link['title'] : '';
$cta_text = $link_title ?: __('Join', 'projecttheme');
$clean_title = $title ? preg_replace('/\s+/', ' ', trim($title)) : '';
$cta_aria_label = $clean_title ? sprintf('%s: %s', $cta_text, $clean_title) : '';
?>
<div id="foundations-in-oil" class="foundations-oil">
  <?php if ($title) : ?>
    <h2 class="foundations-oil__title"><?php echo nl2br(esc_html($title)); ?></h2>
  <?php endif; ?>

  <div class="foundations-oil__gallery">
    <?php foreach ($images as $image) : ?>
      <figure class="foundations-oil__artwork <?php echo esc_attr($image['class']); ?>">
        <?php if ($image['id']) : ?>
          <?php
          echo wp_get_attachment_image($image['id'], 'large', false, [
            'class' => 'foundations-oil__image',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php else : ?>
          <div class="foundations-oil__image-placeholder" aria-hidden="true"></div>
        <?php endif; ?>
      </figure>
    <?php endforeach; ?>

    <div class="foundations-oil__details">
      <?php if ($description) : ?>
        <p class="foundations-oil__description"><?php echo nl2br(esc_html($description)); ?></p>
      <?php endif; ?>
      <?php if ($instructor) : ?>
        <p class="foundations-oil__instructor"><?php echo esc_html($instructor); ?></p>
      <?php endif; ?>
      <?php if ($schedule) : ?>
        <p class="foundations-oil__schedule"><?php echo esc_html($schedule); ?></p>
      <?php endif; ?>
      <?php if ($url) : ?>
        <a
          class="foundations-oil__link"
          href="<?php echo esc_url($url); ?>"
          target="_self"
          <?php if ($cta_aria_label) : ?>aria-label="<?php echo esc_attr($cta_aria_label); ?>"<?php endif; ?>
        >
          <?php echo esc_html($cta_text); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>
