<?php
/**
 * Sign In form.
 */
$title = get_sub_field('title') ?: 'LOGIN';
$email_label = get_sub_field('email_label') ?: 'Email';
$password_label = get_sub_field('password_label') ?: 'Password';
$submit_label = get_sub_field('submit_label') ?: 'Submit';
$redirect = is_user_logged_in() ? home_url('/ratelier/') : '';

$course_map = [
  'foundations-in-oil'             => 'Foundations in Oil',
  'chiaroscuro-light-control'      => 'Chiaroscuro & Light Control',
  'watercolor-layering-techniques' => 'Watercolor & Layering Techniques',
  'life-drawing-anatomy'           => 'Life Drawing & Anatomy',
];

$tier_map = [
  'day-pass'          => 'Day Pass',
  'monthly-residency' => 'Monthly Residency',
];

$course_key = isset($_GET['course']) ? sanitize_key(wp_unslash($_GET['course'])) : '';
$tier_key   = isset($_GET['tier']) ? sanitize_key(wp_unslash($_GET['tier'])) : '';

$context_prefix  = '';
$context_subject = '';

if ($course_key && isset($course_map[$course_key])) {
  $context_prefix  = 'Sign in to reserve: ';
  $context_subject = $course_map[$course_key];
} elseif ($tier_key && isset($tier_map[$tier_key])) {
  $context_prefix  = 'Sign in to activate: ';
  $context_subject = $tier_map[$tier_key];
}
?>
<div class="sign-in">
  <div class="sign-in__layout">
    <div class="sign-in__heading-column">
      <?php if ($title) : ?>
        <h1 class="sign-in__title"><?php echo esc_html($title); ?></h1>
      <?php endif; ?>
      <?php if ($context_subject) : ?>
        <p class="sign-in__context">
          <?php echo esc_html($context_prefix); ?><span class="sign-in__context-subject"><?php echo esc_html($context_subject); ?></span>
        </p>
      <?php endif; ?>
    </div>

    <div class="sign-in__form-wrap">
      <?php
      wp_login_form([
        'echo' => true,
        'redirect' => $redirect ?: home_url('/ratelier/'),
        'label_username' => $email_label,
        'label_password' => $password_label,
        'label_remember' => '',
        'label_log_in' => $submit_label,
        'id_username' => 'sign-in-email',
        'id_password' => 'sign-in-password',
        'id_submit' => 'sign-in-submit',
        'remember' => false,
        'value_username' => '',
        'value_remember' => false,
      ]);
      ?>
      <p class="sign-in__demo-note">This is a student project for FH JOANNEUM. Sign-in and studio bookings are simulated.</p>
    </div>
  </div>
</div>
