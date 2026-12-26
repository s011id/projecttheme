<?php
/**
 * Maxina profile and studio photo collage.
 */
$name = get_sub_field('maxina_name');
$description = get_sub_field('maxina_description');
$maxina_bio = 'Fine artist and community manager. She runs the open studio access program, hosts weekly peer feedback circles, and leads life drawing sessions.';
$images = [
  [
    'id' => get_sub_field('maxina_image_one'),
    'file' => 'pexels-kate-andreeshcheva-35129697-15870647-1280x1920.jpg',
    'class' => 'maxina__image--left',
    'alt_fallback' => 'Maxina Musterfrau working beside paintings in the Ratelier studio',
  ],
  [
    'id' => get_sub_field('maxina_image_two'),
    'file' => 'pexels-kate-andreeshcheva-35129697-15870625-1280x1920.jpg',
    'class' => 'maxina__image--top-right',
    'alt_fallback' => 'Portrait of co-founder Maxina Musterfrau in the Ratelier painting studio',
  ],
  [
    'id' => get_sub_field('maxina_image_three'),
    'file' => 'pexels-kate-andreeshcheva-35129697-15870620-1280x1920.jpg',
    'class' => 'maxina__image--bottom-right',
    'alt_fallback' => 'Maxina Musterfrau preparing canvas and painting materials at Ratelier',
  ],
];

if (!$name) {
  $name = 'Maxina';
}
if (!$description || $description === 'Maxina brings her painting practice and passion for traditional art to the Ratelier studio community.') {
  $description = $maxina_bio;
}

$upload = wp_upload_dir();
?>
<div class="maxina__layout">
  <?php foreach ($images as $image) : ?>
    <figure class="maxina__image <?php echo esc_attr($image['class']); ?>">
      <?php if ($image['id']) : ?>
        <?php
        $img_attrs = [
          'class' => 'maxina__image-element',
          'loading' => 'lazy',
          'decoding' => 'async',
        ];
        $existing_alt = trim((string) get_post_meta((int) $image['id'], '_wp_attachment_image_alt', true));
        if ($existing_alt === '') {
          $img_attrs['alt'] = $image['alt_fallback'];
        }
        echo wp_get_attachment_image($image['id'], 'large', false, $img_attrs);
        ?>
      <?php else : ?>
        <img
          class="maxina__image-element"
          src="<?php echo esc_url(trailingslashit($upload['baseurl']) . '2026/11/' . $image['file']); ?>"
          alt="<?php echo esc_attr($image['alt_fallback']); ?>"
          loading="lazy"
          decoding="async"
        >
      <?php endif; ?>
    </figure>
  <?php endforeach; ?>

  <div class="maxina__details">
    <?php if ($name) : ?>
      <h2 class="maxina__name"><?php echo esc_html($name); ?></h2>
    <?php endif; ?>
    <?php if ($description) : ?>
      <p class="maxina__description"><?php echo nl2br(esc_html($description)); ?></p>
    <?php endif; ?>
  </div>
</div>
