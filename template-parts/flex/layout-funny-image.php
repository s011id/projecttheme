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
?>
<div class="funny-image__layout">
  <figure class="funny-image__figure">
    <?php if ($image_id) : ?>
      <?php
      echo wp_get_attachment_image($image_id, 'full', false, [
        'class' => 'funny-image__photo',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    <?php else : ?>
      <img
        class="funny-image__photo"
        src="<?php echo esc_url($image_url); ?>"
        alt="A cluttered art studio filled with easels, furniture, and supplies"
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
