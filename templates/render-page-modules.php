<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen 
  $opts = [
    'name'       => get_row_layout(),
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

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'how_it_works':
      get_template_part('template-parts/flex/layout', 'how-it-works'); break;

    case 'popular_this_month':
    case 'popular_this_month_10':
    case 'all_time_favourites':
      get_template_part('template-parts/flex/layout', 'popular-this-month'); break;

    case 'login_screen':
      get_template_part('template-parts/flex/layout', 'login-screen'); break;

    case 'swap_and_discover':
      get_template_part('template-parts/flex/layout', 'swap-and-discover'); break;

    case 'title':
      get_template_part('template-parts/flex/layout', 'title'); break;

    case 'button':
      get_template_part('template-parts/flex/layout', 'button'); break;

    case 'search_bar':
      get_template_part('template-parts/flex/layout', 'search-bar'); break;

    case 'register_screen':
      get_template_part('template-parts/flex/layout', 'register-screen'); break;

    case 'about_us':
      get_template_part('template-parts/flex/layout', 'about-us'); break;

    case 'community':
      get_template_part('template-parts/flex/layout', 'community'); break;

    case 'upload_flow':
      get_template_part('template-parts/flex/layout', 'upload-flow'); break;

    case 'listing_book':
      get_template_part('template-parts/flex/layout', 'listing-book'); break;

    case 'profile_banner':
      get_template_part('template-parts/flex/layout', 'profile-banner'); break;

    case 'pref':
      get_template_part('template-parts/flex/layout', 'pref'); break;

    case 'books_listed':
      get_template_part('template-parts/flex/layout', 'books-listed'); break;
  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

endwhile;