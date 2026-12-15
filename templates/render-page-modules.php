<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

// Topic pairs that require a full-width 4px separation line matching Figma
// Key format: "<previous_layout>|<current_layout>" => visibility mode ('everywhere' | 'mobile-only')
$separator_pairs = [
  // Home Page (Desktop & Mobile)
  'introduction|activities'                           => 'everywhere',
  'activities|short_workshops'                        => 'everywhere',
  'short_workshops|made_in_ratelier'                  => 'everywhere',

  // Workshops Page (Desktop & Mobile)
  'intro_to_workshop|foundations_in_oil'              => 'everywhere',
  'foundations_in_oil|chiaroscuro_light_control'      => 'everywhere',
  'chiaroscuro_light_control|watercolor_layering_techniques' => 'everywhere',
  'watercolor_layering_techniques|life_drawing_anatomy'      => 'everywhere',

  // Open Atelier Page (Desktop & Mobile)
  'the_process|tiers'                                 => 'everywhere',

  // About Page (Desktop: 3 lines, Mobile: 5 lines)
  'about|who_are_we'                                  => 'mobile-only',
  'who_are_we|about_us'                               => 'everywhere',
  'maxina|max'                                        => 'mobile-only',
  'max|funny_image'                                   => 'everywhere',
  'funny_image|ratelier_information'                  => 'everywhere',
];

$prev_layout = null;

while (have_rows('page_modules')) : the_row();

  $current_layout = get_row_layout();

  // Auto-insert separation line between matching topic pairs if no ACF lines_separator was placed between them
  if ($prev_layout !== null && $prev_layout !== 'lines_separator' && $current_layout !== 'lines_separator') {
    $pair_key = $prev_layout . '|' . $current_layout;
    if (isset($separator_pairs[$pair_key])) {
      $sep_class = 'lines_separator section section--bg-none py-0';
      if ($separator_pairs[$pair_key] === 'mobile-only') {
        $sep_class .= ' lines_separator--mobile-only';
      }
      echo '<section class="' . esc_attr($sep_class) . '"><div class="container-none">';
      get_template_part('template-parts/flex/layout', 'lines-separator');
      echo '</div></section>';
    }
  }

  $prev_layout = $current_layout;

  // Section-Optionen 
  $opts = [
    'name'       => $current_layout,
    'container'  => get_sub_field('container') ?: 'container-lg',
    'padding_y'  => get_sub_field('padding_y') ?: 'py-5',
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'lines_separator':
      get_template_part('template-parts/flex/layout', 'lines-separator'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'main_pages_desktop':
      get_template_part('template-parts/flex/layout', 'main-pages-desktop'); break;

    case 'home_desktop':
      get_template_part('template-parts/flex/layout', 'home-desktop'); break;

    case 'introduction':
      get_template_part('template-parts/flex/layout', 'introduction'); break;

    case 'activities':
      get_template_part('template-parts/flex/layout', 'activities'); break;

    case 'short_workshops':
      get_template_part('template-parts/flex/layout', 'short-workshops'); break;

    case 'foundations_in_oil':
      get_template_part('template-parts/flex/layout', 'foundations-in-oil'); break;

    case 'chiaroscuro_light_control':
      get_template_part('template-parts/flex/layout', 'chiaroscuro-light-control'); break;

    case 'watercolor_layering_techniques':
      get_template_part('template-parts/flex/layout', 'watercolor-layering-techniques'); break;

    case 'life_drawing_anatomy':
      get_template_part('template-parts/flex/layout', 'life-drawing-anatomy'); break;

    case 'made_in_ratelier':
      get_template_part('template-parts/flex/layout', 'made-in-ratelier'); break;

    case 'paintings_collection':
      get_template_part('template-parts/flex/layout', 'paintings-collection'); break;

    case 'intro_to_workshop':
      get_template_part('template-parts/flex/layout', 'intro-to-workshop'); break;

    case 'workshops':
      get_template_part('template-parts/flex/layout', 'workshops'); break;

    case 'open_atelier':
      get_template_part('template-parts/flex/layout', 'open-atelier'); break;

    case 'the_process':
      get_template_part('template-parts/flex/layout', 'the-process'); break;

    case 'tiers':
      get_template_part('template-parts/flex/layout', 'tiers'); break;

    case 'about':
      get_template_part('template-parts/flex/layout', 'about'); break;

    case 'who_are_we':
      get_template_part('template-parts/flex/layout', 'who-are-we'); break;

    case 'about_us':
      get_template_part('template-parts/flex/layout', 'about-us'); break;

    case 'maxina':
      get_template_part('template-parts/flex/layout', 'maxina'); break;

    case 'max':
      get_template_part('template-parts/flex/layout', 'max'); break;

    case 'funny_image':
      get_template_part('template-parts/flex/layout', 'funny-image'); break;

    case 'ratelier_information':
      get_template_part('template-parts/flex/layout', 'ratelier-information'); break;

    case 'sign_in':
      get_template_part('template-parts/flex/layout', 'sign-in'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;