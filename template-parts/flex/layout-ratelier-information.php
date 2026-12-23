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
        <p><a href="mailto:<?php echo esc_attr($email_one); ?>"><?php echo esc_html($email_one); ?></a></p>
      <?php endif; ?>
      <?php if ($email_two) : ?>
        <p><a href="mailto:<?php echo esc_attr($email_two); ?>"><?php echo esc_html($email_two); ?></a></p>
      <?php endif; ?>
    </div>
    <?php if ($phone) : ?>
      <?php $phone_href = preg_replace('/[^0-9+]/', '', $phone); ?>
      <p class="ratelier-information__phone">Phone: <a href="tel:<?php echo esc_attr($phone_href); ?>"><?php echo esc_html($phone); ?></a></p>
    <?php endif; ?>
  </div>
</div>
