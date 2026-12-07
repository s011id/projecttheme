<?php
/**
 * Alternating activities with image slots.
 */
$activities = [
  [
    'image' => get_sub_field('masterclass_image'),
    'title' => get_sub_field('masterclass_title'),
    'description' => get_sub_field('masterclass_description'),
  ],
  [
    'image' => get_sub_field('studio_image'),
    'title' => get_sub_field('studio_title'),
    'description' => get_sub_field('studio_description'),
  ],
  [
    'image' => get_sub_field('community_image'),
    'title' => get_sub_field('community_title'),
    'description' => get_sub_field('community_description'),
  ],
];
?>
<div class="activities__list">
  <?php foreach ($activities as $index => $activity) : ?>
    <article class="activities__item<?php echo $index % 2 ? ' activities__item--reverse' : ''; ?>">
      <div class="activities__image-wrap">
        <?php if ($activity['image']) : ?>
          <?php
          echo wp_get_attachment_image($activity['image'], 'medium_large', false, [
            'class' => 'activities__image',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php else : ?>
          <div class="activities__image-placeholder" aria-hidden="true"></div>
        <?php endif; ?>
      </div>

      <div class="activities__content">
        <?php if ($activity['title']) : ?>
          <h2 class="activities__title"><?php echo esc_html($activity['title']); ?></h2>
        <?php endif; ?>
        <?php if ($activity['description']) : ?>
          <p class="activities__description"><?php echo esc_html($activity['description']); ?></p>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>
