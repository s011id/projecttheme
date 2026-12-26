<?php
/**
 * Chiaroscuro and light control workshop feature.
 */
$title = get_sub_field('chiaroscuro_title');
$description = get_sub_field('chiaroscuro_description');
$instructor = get_sub_field('chiaroscuro_instructor');
$schedule = get_sub_field('chiaroscuro_schedule');
$link = get_sub_field('chiaroscuro_link');
$sign_in_page = get_page_by_path('sign-in');
$url = add_query_arg(
  'course',
  'chiaroscuro-light-control',
  $sign_in_page ? get_permalink($sign_in_page) : home_url('/sign-in/')
);
$images = [
  [
    'id' => get_sub_field('chiaroscuro_image_one'),
    'class' => 'chiaroscuro__artwork--first',
  ],
  [
    'id' => get_sub_field('chiaroscuro_image_two'),
    'class' => 'chiaroscuro__artwork--second',
  ],
  [
    'id' => get_sub_field('chiaroscuro_image_three'),
    'class' => 'chiaroscuro__artwork--third',
  ],
];
$link_title = is_array($link) && !empty($link['title']) ? $link['title'] : '';
$cta_text = $link_title ?: __('Join', 'projecttheme');
$clean_title = $title ? preg_replace('/\s+/', ' ', trim($title)) : '';
$cta_aria_label = $clean_title ? sprintf('%s: %s', $cta_text, $clean_title) : '';
?>
<div id="chiaroscuro-light-control" class="chiaroscuro">
  <div class="chiaroscuro__gallery">
    <?php if ($title) : ?>
      <h2 class="chiaroscuro__title"><?php echo nl2br(esc_html($title)); ?></h2>
    <?php endif; ?>

    <?php foreach ($images as $image) : ?>
      <figure class="chiaroscuro__artwork <?php echo esc_attr($image['class']); ?>">
        <?php if ($image['id']) : ?>
          <?php
          echo wp_get_attachment_image($image['id'], 'large', false, [
            'class' => 'chiaroscuro__image',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php else : ?>
          <div class="chiaroscuro__image-placeholder" aria-hidden="true"></div>
        <?php endif; ?>
      </figure>
    <?php endforeach; ?>

    <div class="chiaroscuro__details">
      <?php if ($description) : ?>
        <p class="chiaroscuro__description"><?php echo nl2br(esc_html($description)); ?></p>
      <?php endif; ?>
      <?php if ($instructor) : ?>
        <p class="chiaroscuro__instructor"><?php echo esc_html($instructor); ?></p>
      <?php endif; ?>
      <?php if ($schedule) : ?>
        <p class="chiaroscuro__schedule"><?php echo esc_html($schedule); ?></p>
      <?php endif; ?>
      <?php if ($url) : ?>
        <a
          class="chiaroscuro__link"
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
