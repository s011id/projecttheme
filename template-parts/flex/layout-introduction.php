<?php
/**
 * Introduction statement and story link.
 */
$text = get_sub_field('text');
$cta = get_sub_field('cta');

$cta_url = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="introduction__content">
  <?php if ($text) : ?>
    <p class="introduction__text"><?php echo nl2br(esc_html($text)); ?></p>
  <?php endif; ?>

  <?php if ($cta_url) : ?>
    <a
      class="introduction__link"
      href="<?php echo esc_url($cta_url); ?>"
      target="<?php echo esc_attr($cta_target); ?>"
      rel="<?php echo esc_attr($cta_rel); ?>"
    >
      <?php echo esc_html($cta_title ?: __('Read our full story', 'projecttheme')); ?>
    </a>
  <?php endif; ?>
</div>
