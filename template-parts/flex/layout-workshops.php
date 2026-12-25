<?php
/**
 * Workshops hero.
 */
$title = get_sub_field('title');
$image_id = get_sub_field('background_image');
?>
<div class="workshops-hero">
  <?php if ($image_id) : ?>
    <div class="workshops__background" aria-hidden="true">
      <?php
      echo wp_get_attachment_image($image_id, 'full', false, [
        'class' => 'workshops__image',
        'alt' => '',
        'loading' => 'eager',
        'decoding' => 'async',
      ]);
      ?>
    </div>
  <?php endif; ?>

  <?php if ($title) : ?>
    <div class="workshops__content cover-hero__content">
      <h1 class="workshops__title"><?php echo nl2br(esc_html($title)); ?></h1>
      <div class="cover-hero__meta">
        <p class="cover-hero__subtitle">RATELIER. CLASSICAL WORKSHOPS</p>
        <p class="cover-hero__summary">Structured multi-week courses and weekend intensives rooted in pigment mixing, chiaroscuro value control, luminous watercolor glazes, and living anatomy.</p>
      </div>
    </div>
  <?php endif; ?>
</div>
