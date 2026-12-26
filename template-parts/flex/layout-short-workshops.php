<?php
/**
 * Short workshop course cards.
 */
$workshops = [
  [
    'class' => 'short-workshops__item--image-right',
    'image' => get_sub_field('oil_image'),
    'title' => get_sub_field('oil_title'),
    'description' => get_sub_field('oil_description'),
    'schedule' => get_sub_field('oil_schedule'),
    'link' => get_sub_field('oil_link'),
    'anchor' => 'foundations-in-oil',
  ],
  [
    'class' => 'short-workshops__item--centered',
    'image' => get_sub_field('drama_image'),
    'title' => get_sub_field('drama_title'),
    'description' => get_sub_field('drama_description'),
    'schedule' => get_sub_field('drama_schedule'),
    'link' => get_sub_field('drama_link'),
    'anchor' => 'chiaroscuro-light-control',
  ],
  [
    'class' => 'short-workshops__item--image-left',
    'image' => get_sub_field('figure_image'),
    'title' => get_sub_field('figure_title'),
    'description' => get_sub_field('figure_description'),
    'schedule' => get_sub_field('figure_schedule'),
    'link' => get_sub_field('figure_link'),
    'anchor' => 'life-drawing-anatomy',
  ],
];
$workshops_page = get_page_by_path('workshops');
$workshops_url = $workshops_page ? get_permalink($workshops_page) : home_url('/workshops/');
?>
<div class="short-workshops__list">
  <?php foreach ($workshops as $workshop) :
    $link = is_array($workshop['link']) ? $workshop['link'] : [];
    $link_title = !empty($link['title']) ? $link['title'] : '';
    $cta_text = $link_title ?: __('Check Courses', 'projecttheme');
    $clean_title = !empty($workshop['title']) ? preg_replace('/\s+/', ' ', trim($workshop['title'])) : '';
    $cta_aria_label = $clean_title ? sprintf('%s: %s', $cta_text, $clean_title) : '';
  ?>
    <article class="short-workshops__item <?php echo esc_attr($workshop['class']); ?>">
      <div class="short-workshops__content">
        <?php if ($workshop['title']) : ?>
          <h2 class="short-workshops__title"><?php echo esc_html($workshop['title']); ?></h2>
        <?php endif; ?>

        <div class="short-workshops__details">
          <?php if ($workshop['description']) : ?>
            <p class="short-workshops__description"><?php echo esc_html($workshop['description']); ?></p>
          <?php endif; ?>
          <?php if ($workshop['schedule']) : ?>
            <p class="short-workshops__schedule"><?php echo esc_html($workshop['schedule']); ?></p>
          <?php endif; ?>
          <a
            class="short-workshops__link"
            href="<?php echo esc_url($workshops_url . '#' . $workshop['anchor']); ?>"
            <?php if ($cta_aria_label) : ?>aria-label="<?php echo esc_attr($cta_aria_label); ?>"<?php endif; ?>
          >
            <?php echo esc_html($cta_text); ?>
          </a>
        </div>
      </div>

      <div class="short-workshops__media">
        <?php if ($workshop['image']) : ?>
          <?php
          echo wp_get_attachment_image($workshop['image'], 'large', false, [
            'class' => 'short-workshops__image',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]);
          ?>
        <?php else : ?>
          <div class="short-workshops__image-placeholder" aria-hidden="true"></div>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</div>

<div class="short-workshops__footer-cta">
  <a class="editorial-bridge-link" href="<?php echo esc_url($workshops_url); ?>">
    <?php esc_html_e('Explore All Workshops', 'projecttheme'); ?>
  </a>
</div>
