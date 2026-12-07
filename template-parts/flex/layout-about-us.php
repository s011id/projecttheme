<?php
/**
 * About page section heading.
 */
$title = get_sub_field('about_us_title');

if (!$title) {
  $title = 'ABOUT US';
}
?>
<div class="about-us__layout">
  <?php if ($title) : ?>
    <h2 class="about-us__title"><?php echo nl2br(esc_html($title)); ?></h2>
  <?php endif; ?>
</div>
