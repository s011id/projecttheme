<?php
/**
 * Life drawing and anatomy workshop feature.
 */
$title = get_sub_field('life_drawing_title');
$hero_image = get_sub_field('life_drawing_image_one');
$secondary_image = get_sub_field('life_drawing_image_two');
$description = get_sub_field('life_drawing_description');
$instructor = get_sub_field('life_drawing_instructor');
$schedule = get_sub_field('life_drawing_schedule');
$link = get_sub_field('life_drawing_link');
$sign_in_page = get_page_by_path('sign-in');
$url = add_query_arg(
  'course',
  'life-drawing-anatomy',
  $sign_in_page ? get_permalink($sign_in_page) : home_url('/sign-in/')
);
$link_title = is_array($link) && !empty($link['title']) ? $link['title'] : '';
$cta_text = $link_title ?: __('Join', 'projecttheme');
$clean_title = $title ? preg_replace('/\s+/', ' ', trim($title)) : '';
$cta_aria_label = $clean_title ? sprintf('%s: %s', $cta_text, $clean_title) : '';
?>
<div id="life-drawing-anatomy" class="life-drawing">
  <?php if ($title) : ?>
    <h2 class="life-drawing__title"><?php echo nl2br(esc_html($title)); ?></h2>
  <?php endif; ?>

  <div class="life-drawing__hero">
    <?php if ($hero_image) : ?>
      <?php
      echo wp_get_attachment_image($hero_image, 'large', false, [
        'class' => 'life-drawing__image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    <?php else : ?>
      <div class="life-drawing__image-placeholder" aria-hidden="true"></div>
    <?php endif; ?>
  </div>

  <div class="life-drawing__secondary">
    <?php if ($secondary_image) : ?>
      <?php
      echo wp_get_attachment_image($secondary_image, 'large', false, [
        'class' => 'life-drawing__image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    <?php else : ?>
      <div class="life-drawing__image-placeholder" aria-hidden="true"></div>
    <?php endif; ?>
  </div>

  <div class="life-drawing__details">
    <?php if ($description) : ?>
      <p class="life-drawing__description"><?php echo nl2br(esc_html($description)); ?></p>
    <?php endif; ?>
    <?php if ($instructor) : ?>
      <p class="life-drawing__instructor"><?php echo esc_html($instructor); ?></p>
    <?php endif; ?>
    <?php if ($schedule) : ?>
      <p class="life-drawing__schedule"><?php echo esc_html($schedule); ?></p>
    <?php endif; ?>
    <?php if ($url) : ?>
      <a
        class="life-drawing__link"
        href="<?php echo esc_url($url); ?>"
        target="_self"
        <?php if ($cta_aria_label) : ?>aria-label="<?php echo esc_attr($cta_aria_label); ?>"<?php endif; ?>
      >
        <?php echo esc_html($cta_text); ?>
      </a>
    <?php endif; ?>
  </div>
</div>
