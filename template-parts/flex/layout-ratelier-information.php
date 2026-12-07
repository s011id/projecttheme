<?php
/**
 * Ratelier address and contact information.
 */
$title = get_sub_field('ratelier_information_title') ?: 'RATELIER';
$address = get_sub_field('ratelier_information_address') ?: 'Musterstraße 1, 8020 Graz';
$opening_hours = get_sub_field('ratelier_information_opening_hours') ?: 'Open during workshop hours and scheduled open studio sessions.';
$email_one = get_sub_field('ratelier_information_email_one') ?: 'max@mustermann.at';
$email_two = get_sub_field('ratelier_information_email_two') ?: 'maxina@musterfrau.at';
$phone = get_sub_field('ratelier_information_phone') ?: '0123456789';
?>
<div class="ratelier-information__panel">
  <h2 class="ratelier-information__title"><?php echo esc_html($title); ?></h2>
  <div class="ratelier-information__details">
    <p class="ratelier-information__address"><?php echo esc_html($address); ?></p>
    <p class="ratelier-information__hours"><?php echo nl2br(esc_html($opening_hours)); ?></p>
    <div class="ratelier-information__emails">
      <?php if ($email_one) : ?>
        <p><?php echo esc_html($email_one); ?></p>
      <?php endif; ?>
      <?php if ($email_two) : ?>
        <p><?php echo esc_html($email_two); ?></p>
      <?php endif; ?>
    </div>
    <?php if ($phone) : ?>
      <p class="ratelier-information__phone">Phone: <?php echo esc_html($phone); ?></p>
    <?php endif; ?>
  </div>
</div>
