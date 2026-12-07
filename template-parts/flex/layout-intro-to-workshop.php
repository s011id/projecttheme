<?php
$quote = get_sub_field('quote');
$attribution = get_sub_field('attribution');
$disclaimer = get_sub_field('disclaimer');
?>
<div class="intro-to-workshop__quote-wrap">
  <?php if ($quote) : ?>
    <blockquote class="intro-to-workshop__quote">
      <?php echo nl2br(esc_html($quote)); ?>
    </blockquote>
  <?php endif; ?>

  <?php if ($attribution) : ?>
    <p class="intro-to-workshop__attribution"><?php echo esc_html($attribution); ?></p>
  <?php endif; ?>
</div>

<?php if ($disclaimer) : ?>
  <p class="intro-to-workshop__disclaimer"><?php echo nl2br(esc_html($disclaimer)); ?></p>
<?php endif; ?>
