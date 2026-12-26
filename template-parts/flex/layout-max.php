<?php
/**
 * Max profile and studio photo collage.
 */
$name = get_sub_field('max_name');
$description = get_sub_field('max_description');
$images = [
  [
    'id' => get_sub_field('max_image_one'),
    'file' => 'pexels-silverkblack-39205321-1920x1080.jpg',
    'class' => 'max__image--top-left',
    'alt_fallback' => 'Max Mustermann painting in natural studio light at Ratelier',
  ],
  [
    'id' => get_sub_field('max_image_two'),
    'file' => 'pexels-silverkblack-36697965-1920x1080.jpg',
    'class' => 'max__image--middle-right',
    'alt_fallback' => 'Portrait of co-founder Max Mustermann with painting brushes at Ratelier',
  ],
  [
    'id' => get_sub_field('max_image_three'),
    'file' => 'pexels-silverkblack-39205379-2-1920x1080.jpg',
    'class' => 'max__image--bottom-left',
    'alt_fallback' => 'Max Mustermann reviewing oil painting studies inside the Ratelier studio',
  ],
];

if (!$name) {
  $name = 'Max Mustermann';
}

$upload = wp_upload_dir();
?>
<div class="max__layout">
  <div class="max__details">
    <?php if ($name) : ?>
      <h2 class="max__name"><?php echo esc_html($name); ?></h2>
    <?php endif; ?>
    <?php if ($description) : ?>
      <p class="max__description"><?php echo nl2br(esc_html($description)); ?></p>
    <?php endif; ?>
  </div>

  <?php foreach ($images as $image) : ?>
    <figure class="max__image <?php echo esc_attr($image['class']); ?>">
      <?php if ($image['id']) : ?>
        <?php
        $img_attrs = [
          'class' => 'max__image-element',
          'loading' => 'lazy',
          'decoding' => 'async',
        ];
        $existing_alt = trim((string) get_post_meta((int) $image['id'], '_wp_attachment_image_alt', true));
        if ($existing_alt === '') {
          $img_attrs['alt'] = $image['alt_fallback'];
        }
        echo wp_get_attachment_image($image['id'], 'full', false, $img_attrs);
        ?>
      <?php else : ?>
        <img
          class="max__image-element"
          src="<?php echo esc_url(trailingslashit($upload['baseurl']) . '2026/11/' . $image['file']); ?>"
          alt="<?php echo esc_attr($image['alt_fallback']); ?>"
          loading="lazy"
          decoding="async"
        >
      <?php endif; ?>
    </figure>
  <?php endforeach; ?>
</div>
