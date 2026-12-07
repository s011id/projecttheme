<?php
/**
 * The Process section for the Open Atelier page.
 */
$title = get_sub_field('the_process_title');
$image_id = get_sub_field('the_process_image');
$steps = get_sub_field('the_process_steps');

$process_defaults = [
  [
    'step_title' => 'The Pass',
    'step_description' => 'Select a single day rate or secure a monthly residency.',
  ],
  [
    'step_title' => 'The Reservation',
    'step_description' => 'Claim your easel in advance. Space is intentionally limited to preserve absolute focus.',
  ],
  [
    'step_title' => 'The Setup',
    'step_description' => 'Bring your canvas and pigments. We supply the professional easels, brush washing stations, and odorless solvents.',
  ],
];

if (!is_array($steps) || !$steps) {
  $steps = $process_defaults;
} else {
  foreach ($steps as $index => $step) {
    if (!is_array($step)) {
      continue;
    }

    if (empty($step['step_title']) && isset($process_defaults[$index])) {
      $step['step_title'] = $process_defaults[$index]['step_title'];
    }
    if (empty($step['step_description']) && isset($process_defaults[$index])) {
      $step['step_description'] = $process_defaults[$index]['step_description'];
    }

    $steps[$index] = $step;
  }

  foreach ($process_defaults as $index => $default_step) {
    if (!isset($steps[$index])) {
      $steps[$index] = $default_step;
    }
  }
}
?>
<div class="the-process">
  <?php if ($title) : ?>
    <h2 class="the-process__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if (is_array($steps) && $steps) : ?>
    <ol class="the-process__steps">
      <?php $step_number = 1; ?>
      <?php foreach ($steps as $step) : ?>
        <?php
        $step_title = is_array($step) && !empty($step['step_title']) ? $step['step_title'] : '';
        $step_description = is_array($step) && !empty($step['step_description']) ? $step['step_description'] : '';
        if (!$step_title) {
          continue;
        }
        ?>
        <li class="the-process__step">
          <h3 class="the-process__step-title">
            <span class="the-process__step-number" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $step_number)); ?></span>
            <span class="the-process__step-divider" aria-hidden="true">|</span>
            <span><?php echo esc_html($step_title); ?></span>
          </h3>
          <?php if ($step_description) : ?>
            <p class="the-process__step-description"><?php echo nl2br(esc_html($step_description)); ?></p>
          <?php endif; ?>
        </li>
        <?php $step_number++; ?>
      <?php endforeach; ?>
    </ol>
  <?php endif; ?>

  <?php if ($image_id) : ?>
    <figure class="the-process__image">
      <?php
      echo wp_get_attachment_image($image_id, 'large', false, [
        'class' => 'the-process__image-element',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    </figure>
  <?php endif; ?>
</div>
