<?php
/**
 * About page introduction.
 */
$title = get_sub_field('who_are_we_title');
$description = get_sub_field('who_are_we_description');

if (!$title) {
  $title = "SO,\nWHO ARE WE?";
}
?>
<div class="who-are-we__layout">
  <?php if ($title) : ?>
    <h2 class="who-are-we__title"><?php echo nl2br(esc_html($title)); ?></h2>
  <?php endif; ?>

  <?php if ($description) : ?>
    <p class="who-are-we__description"><?php echo nl2br(esc_html($description)); ?></p>
  <?php endif; ?>
</div>
