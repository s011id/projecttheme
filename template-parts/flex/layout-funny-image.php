<?php
/**
 * Studio photo with a humorous quote.
 */
$image_id = get_sub_field('funny_image_photo');
$quote = get_sub_field('funny_image_quote');
$attribution = get_sub_field('funny_image_attribution');

if (!$quote) {
  $quote = '“Our very tidy, clean, and simple office.”';
}
if (!$attribution) {
  $attribution = '- Maxina';
}

$upload = wp_upload_dir();
$image_url = trailingslashit($upload['baseurl']) . '2026/11/gabriella-clare-marino-UFGqtAkaYmo-unsplash-1920x1280.jpg';
$studio_alt_fallback = 'A cluttered art studio filled with easels, canvases, furniture, and painting supplies';
?>
<div class="funny-image__layout">
  <figure class="funny-image__figure">
    <?php if ($image_id) : ?>
      <?php
      $img_attrs = [
        'class' => 'funny-image__photo',
        'loading' => 'lazy',
        'decoding' => 'async',
      ];
      $existing_alt = trim((string) get_post_meta((int) $image_id, '_wp_attachment_image_alt', true));
      if ($existing_alt === '') {
        $img_attrs['alt'] = $studio_alt_fallback;
      }
      echo wp_get_attachment_image($image_id, 'full', false, $img_attrs);
      ?>
    <?php else : ?>
      <img
        class="funny-image__photo"
        src="<?php echo esc_url($image_url); ?>"
        alt="<?php echo esc_attr($studio_alt_fallback); ?>"
        loading="lazy"
        decoding="async"
      >
    <?php endif; ?>

    <?php if ($quote || $attribution) : ?>
      <figcaption class="funny-image__caption">
        <?php if ($quote) : ?>
          <span><?php echo esc_html($quote); ?></span>
        <?php endif; ?>
        <?php if ($attribution) : ?>
          <cite><?php echo esc_html($attribution); ?></cite>
        <?php endif; ?>
      </figcaption>
    <?php endif; ?>
  </figure>
</div>
