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
    'alt_fallback' => 'Alpine Light: sunlit mountain valley oil painting created at Ratelier',
  ],
  [
    'class' => 'paintings-collection__item--reverse',
    'image' => get_sub_field('cottage_image'),
    'title' => get_sub_field('cottage_title'),
    'quote' => get_sub_field('cottage_quote'),
    'artist' => get_sub_field('cottage_artist'),
    'date' => get_sub_field('cottage_date'),
    'alt_fallback' => 'Cottage Garden: warm garden cottage oil painting created at Ratelier',
  ],
  [
    'class' => 'paintings-collection__item--image-left paintings-collection__item--portrait',
    'image' => get_sub_field('midnight_image'),
    'title' => get_sub_field('midnight_title'),
    'quote' => get_sub_field('midnight_quote'),
    'artist' => get_sub_field('midnight_artist'),
    'date' => get_sub_field('midnight_date'),
    'alt_fallback' => 'Midnight Flora: dark botanical still-life painting created at Ratelier',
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
              $img_attrs = [
                'class' => 'paintings-collection__image',
                'loading' => 'lazy',
                'decoding' => 'async',
              ];
              $existing_alt = trim((string) get_post_meta((int) $painting['image'], '_wp_attachment_image_alt', true));
              if ($existing_alt === '') {
                $img_attrs['alt'] = $painting['alt_fallback'];
              }
              echo wp_get_attachment_image($painting['image'], 'large', false, $img_attrs);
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

<div class="paintings-collection__cta">
  <p class="paintings-collection__cta-text">
    <span><?php esc_html_e('Want studio feedback?', 'projecttheme'); ?></span>
    <a class="editorial-bridge-link" href="<?php echo esc_url(home_url('/submit/')); ?>">
      <?php esc_html_e('Submit a piece for critique', 'projecttheme'); ?>
    </a>
  </p>
</div>
