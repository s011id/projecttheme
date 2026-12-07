<?php
/**
 * MADE IN RATELIER wordmark.
 */
$title = get_sub_field('title');
?>
<?php if ($title) : ?>
  <div class="made-in-ratelier">
    <h2 class="made-in-ratelier__title"><?php echo esc_html($title); ?></h2>
  </div>
<?php endif; ?>
