<?php

// ACF functions here

// Pruned Round 5 whisper-quiet per-section accents (4 subtle marks total across the site)
// so the 2 monumental cross-subpage Maxina & Max strokes per page are the undisputed visual stars.
function projecttheme_get_section_brushstrokes(string $name): array {
    $map = [
        'introduction'         => ['brush-little-wisp-botanical.png'],
        'paintings_collection' => ['brush-little-dab-ochre.png'],
        'intro_to_workshop'    => ['brush-little-wisp-botanical.png'],
        'ratelier_information' => ['brush-little-wisp-botanical.png'],
    ];

    return $map[$name] ?? [];
}

// Page-level monumental cross-subpage brushstrokes (1 Maxina Musterfrau + 1 Max Mustermann per main page).
// Rendered inside #main at z-index: 0 behind transparent 2nd+ subpages (z-index: 1),
// strictly shielded behind every opaque 1st subpage (z-index: 2). Never rendered on Sign In.
function projecttheme_render_page_brush_canvas(string $page_key): void {
    $pages = [
        'home' => [
            'maxina'   => ['file' => 'r6-home-maxina.png',          'w' => 2400, 'h' => 4656],
            'max'      => ['file' => 'r6-home-max.png',             'w' => 2400, 'h' => 4630],
            'r7-short' => ['file' => 'r7-home-short-workshops.png', 'w' => 1800, 'h' => 3344],
        ],
        'workshops' => [
            'maxina'   => ['file' => 'r6-workshops-maxina.png',     'w' => 2400, 'h' => 4820],
            'max'      => ['file' => 'r6-workshops-max.png',        'w' => 2560, 'h' => 4236],
            'r7-mid'   => ['file' => 'r7-workshops-mid.png',        'w' => 1800, 'h' => 3678],
        ],
        'open-atelier' => [
            'maxina'   => ['file' => 'r6-open-atelier-maxina.png',  'w' => 2400, 'h' => 4614],
            'max'      => ['file' => 'r6-open-atelier-max.png',     'w' => 2400, 'h' => 4714],
        ],
        'about' => [
            'maxina'   => ['file' => 'r6-about-maxina.png',         'w' => 2400, 'h' => 6508],
            'max'      => ['file' => 'r6-about-max.png',            'w' => 2400, 'h' => 4682],
        ],
        'submit' => [
            'maxina'   => ['file' => 'r16-submit-maxina.png',       'w' => 2400, 'h' => 6010],
            'max'      => ['file' => 'r16-submit-max.png',          'w' => 2400, 'h' => 4924],
        ],
    ];

    if (!isset($pages[$page_key])) {
        return;
    }

    $base_uri  = get_template_directory_uri() . '/assets/images/brushstrokes/';
    $base_path = get_template_directory() . '/assets/images/brushstrokes/';

    echo '<div class="ratelier-page-brush-canvas ratelier-page-brush-canvas--' . esc_attr($page_key) . '" aria-hidden="true">';
    foreach ($pages[$page_key] as $artist => $meta) {
        $file      = $meta['file'];
        $webp_file = preg_replace('/\.png$/i', '.webp', $file);
        if ($webp_file && file_exists($base_path . $webp_file)) {
            $file = $webp_file;
        }
        $path = $base_path . $file;
        $ver  = file_exists($path) ? '?v=' . filemtime($path) : '';
        $src  = $base_uri . $file . $ver;
        $w    = (int) $meta['w'];
        $h    = (int) $meta['h'];
        if (file_exists($path)) {
            $img_size = @getimagesize($path);
            if (is_array($img_size) && !empty($img_size[0]) && !empty($img_size[1])) {
                $w = (int) $img_size[0];
                $h = (int) $img_size[1];
            }
        }

        echo '<img class="ratelier-monumental ratelier-monumental--' . esc_attr($artist) . '" src="' . esc_url($src) . '" width="' . $w . '" height="' . $h . '" alt="" loading="eager" decoding="sync" draggable="false">';
    }
    echo '</div>';
}

function projecttheme_render_brushstroke_layer(string $name, array $strokes): void {
    if (!$strokes) {
        return;
    }

    $dimensions = [
        'brush-long-sweep-warm.png'       => [835, 261],
        'brush-long-arc-cool.png'         => [736, 296],
        'brush-long-vertical-feather.png' => [204, 873],
        'brush-little-curl-duo.png'       => [566, 579],
        'brush-little-dab-ochre.png'      => [701, 351],
        'brush-little-wisp-botanical.png' => [952, 327],
    ];

    $base_uri  = get_template_directory_uri() . '/assets/images/brushstrokes/';
    $base_path = get_template_directory() . '/assets/images/brushstrokes/';

    echo '<div class="ratelier-brush-layer ratelier-brush-layer--' . esc_attr($name) . '" aria-hidden="true">';
    foreach ($strokes as $index => $file) {
        $n    = $index + 1;
        $path = $base_path . $file;
        $ver  = file_exists($path) ? '?v=' . filemtime($path) : '';
        $src  = $base_uri . $file . $ver;
        $dims = $dimensions[$file] ?? null;
        $size_attr = $dims ? ' width="' . (int) $dims[0] . '" height="' . (int) $dims[1] . '"' : '';
        $pale_class = ($file === 'brush-little-wisp-botanical.png' || $file === 'brush-long-vertical-feather.png') ? ' ratelier-brush--pale' : '';

        echo '<img class="ratelier-brush ratelier-brush--' . (int) $n . $pale_class . '" src="' . esc_url($src) . '"' . $size_attr . ' alt="" loading="eager" decoding="sync" draggable="false">';
    }
    echo '</div>';
}

// ACF helper functions
function section_open(array $opts = []) {
    $name      = $opts['name'] ?? '';
    $id        = $opts['id'] ?? '';
    $bg        = $opts['bg'] ?? 'none';
    $container = $opts['container'] ?? 'container-lg';
    $py        = $opts['padding_y'] ?? 'py-5';
    $show      = $opts['show_on'] ?? 'everywhere'; // everywhere | only-mobile | only-desktop

    // Sichtbarkeits-Klassen mappen (Bootstrap)
    $visClass = '';
    if ($show === 'only-mobile')  $visClass = 'd-lg-none';
    if ($show === 'only-desktop') $visClass = 'd-none d-lg-block';

    $strokes    = projecttheme_get_section_brushstrokes($name);
    $brushClass = $strokes ? 'has-brush-layer' : '';

    $classesSection = trim("section section--bg-{$bg} {$py} {$visClass} {$brushClass}");
    echo '<section'.($id ? ' id="'.esc_attr($id).'"' : '').' class="'.$name.' '.esc_attr($classesSection).'">';

    if ($strokes) {
        projecttheme_render_brushstroke_layer($name, $strokes);
    }

    if ($container !== 'none') {
        echo '<div class="'.esc_attr($container).'">';
    }
}

function section_close(array $opts = []) {
    $container = $opts['container'] ?? 'container-lg';
    if ($container !== 'none') {
        echo '</div>';
    }
    echo '</section>';
}



// Enable ACF Local JSON
add_filter('acf/settings/save_json', function() {
    return get_stylesheet_directory() . '/acf-json';
});

add_filter('acf/settings/load_json', function($paths) {
    unset($paths[0]);
    $paths[] = get_stylesheet_directory() . '/acf-json';

    return $paths;
});