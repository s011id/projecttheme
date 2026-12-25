<?php
/**
 * Editorial collection of paintings.
 */
$paintings = [
  [
    'class' => 'paintings-collection__item--image-left',
    'image' => get_sub_field('mountain_image'),
    'title' => get_sub_field('mountain_title'),
    'quote' => get_sub_field('mountain_quote'),
    'artist' => get_sub_field('mountain_artist'),
    'date' => get_sub_field('mountain_date'),
  ],
  [
    'class' => 'paintings-collection__item--reverse',
    'image' => get_sub_field('cottage_image'),
    'title' => get_sub_field('cottage_title'),
    'quote' => get_sub_field('cottage_quote'),
    'artist' => get_sub_field('cottage_artist'),
    'date' => get_sub_field('cottage_date'),
  ],
  [
    'class' => 'paintings-collection__item--image-left paintings-collection__item--portrait',
    'image' => get_sub_field('midnight_image'),
    'title' => get_sub_field('midnight_title'),
    'quote' => get_sub_field('midnight_quote'),
    'artist' => get_sub_field('midnight_artist'),
    'date' => get_sub_field('midnight_date'),
  ],
];
?>
<div class="paintings-collection__list">
  <?php foreach ($paintings as $index => $painting) : ?>
    <article class="paintings-collection__item <?php echo esc_attr($painting['class']); ?>">
      <div class="paintings-collection__artwork">
        <?php if ($painting['title']) : ?>
          <h2 class="paintings-collection__title"><?php echo esc_html($painting['title']); ?></h2>
        <?php endif; ?>

        <div class="paintings-collection__image-block">
          <div class="paintings-collection__media">
            <?php if ($painting['image']) : ?>
              <?php
              echo wp_get_attachment_image($painting['image'], 'large', false, [
                'class' => 'paintings-collection__image',
                'loading' => 'lazy',
                'decoding' => 'async',
              ]);
              ?>
            <?php else : ?>
              <div class="paintings-collection__image-placeholder" aria-hidden="true"></div>
            <?php endif; ?>
          </div>

          <div class="paintings-collection__metadata">
            <?php if ($painting['artist']) : ?>
              <p class="paintings-collection__artist"><?php echo esc_html($painting['artist']); ?></p>
            <?php endif; ?>
            <?php if ($painting['date']) : ?>
              <p class="paintings-collection__date"><?php echo esc_html($painting['date']); ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <?php if ($painting['quote']) : ?>
        <blockquote class="paintings-collection__quote">
          “<?php echo esc_html($painting['quote']); ?>”
        </blockquote>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
</div>
