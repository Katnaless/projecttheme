<?php
$looking_for_title = get_sub_field('looking_for_title') ?: __('Looking for', 'projecttheme');
$books_read_title = get_sub_field('books_read_title') ?: __('Books Read', 'projecttheme');
$books_read_all_time = get_sub_field('books_read_all_time');
$books_read_this_year = get_sub_field('books_read_this_year');
$preferences_title = get_sub_field('preferences_title') ?: __('Preferences', 'projecttheme');
$looking_for_books = get_sub_field('looking_for_books');
$preferred_genres = get_sub_field('preferred_genres');
$preferred_languages = get_sub_field('preferred_languages');
$preference_ranges = get_sub_field('preference_ranges');
$looking_for_id = wp_unique_id('pref-looking-for-');
$books_read_id = wp_unique_id('pref-books-read-');
$preferences_id = wp_unique_id('pref-preferences-');

if (empty($looking_for_books) && function_exists('get_field')) {
  $library_books = get_field('book_list', 'option');
  $looking_for_books = is_array($library_books) ? array_slice($library_books, 0, 6) : [];
}

if (empty($preferred_genres)) {
  $preferred_genres = [
    ['label' => 'Classics'],
    ['label' => 'Romance'],
    ['label' => 'Fantasy'],
  ];
}

if (empty($preferred_languages)) {
  $preferred_languages = [
    ['label' => 'English'],
    ['label' => 'Hungarian'],
    ['label' => 'German'],
  ];
}

if (empty($preference_ranges)) {
  $preference_ranges = [
    ['left_label' => 'Short Term', 'direction' => 'right', 'right_label' => 'Permanent'],
    ['left_label' => 'Non-Fiction', 'direction' => 'left', 'right_label' => 'Fiction'],
    ['left_label' => '<300 pages', 'direction' => 'right', 'right_label' => '300+ pages'],
  ];
}
?>
<div class="pref-content">
  <section class="pref-looking-for" aria-labelledby="<?php echo esc_attr($looking_for_id); ?>">
    <h2 id="<?php echo esc_attr($looking_for_id); ?>"><?php echo esc_html($looking_for_title); ?></h2>
    <?php if ($looking_for_books): ?>
      <div class="pref-books-grid">
        <?php foreach (array_slice($looking_for_books, 0, 6) as $book): ?>
          <?php
          $cover = $book['book_cover'] ?? '';
          $cover_id = is_array($cover) ? (int) ($cover['ID'] ?? 0) : (int) $cover;
          $book_title = $book['book_title'] ?? '';
          ?>
          <?php if ($cover_id): ?>
            <div class="pref-book-cover">
              <?php echo wp_get_attachment_image($cover_id, 'medium_large', false, ['alt' => $book_title ?: __('Book cover', 'projecttheme'), 'loading' => 'lazy', 'decoding' => 'async']); ?>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <div class="pref-sidebar">
    <section class="pref-books-read" aria-labelledby="<?php echo esc_attr($books_read_id); ?>">
      <h2 id="<?php echo esc_attr($books_read_id); ?>"><?php echo esc_html($books_read_title); ?></h2>
      <div class="pref-reading-stats">
        <div class="pref-reading-stat">
          <strong><?php echo esc_html($books_read_all_time !== '' && $books_read_all_time !== null ? $books_read_all_time : '82'); ?></strong>
          <span><?php esc_html_e('All Time', 'projecttheme'); ?></span>
        </div>
        <div class="pref-reading-stat">
          <strong><?php echo esc_html($books_read_this_year !== '' && $books_read_this_year !== null ? $books_read_this_year : '14'); ?></strong>
          <span><?php esc_html_e('This Year', 'projecttheme'); ?></span>
        </div>
      </div>
    </section>

    <section class="pref-preferences" aria-labelledby="<?php echo esc_attr($preferences_id); ?>">
      <h2 id="<?php echo esc_attr($preferences_id); ?>"><?php echo esc_html($preferences_title); ?></h2>
      <?php if ($preferred_genres): ?>
        <ul class="pref-tags" aria-label="<?php esc_attr_e('Preferred genres', 'projecttheme'); ?>">
          <?php foreach ($preferred_genres as $genre): ?>
            <?php if (!empty($genre['label'])): ?>
              <li><?php echo esc_html($genre['label']); ?></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if ($preferred_languages): ?>
        <ul class="pref-tags" aria-label="<?php esc_attr_e('Preferred languages', 'projecttheme'); ?>">
          <?php foreach ($preferred_languages as $language): ?>
            <?php if (!empty($language['label'])): ?>
              <li class="pref-tag--language" data-type="language"><?php echo esc_html($language['label']); ?></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if ($preference_ranges): ?>
        <div class="pref-ranges">
          <?php foreach ($preference_ranges as $range): ?>
            <?php
            $dir = (isset($range['direction']) && $range['direction'] === 'left') ? 'left' : 'right';
            $symbol = $dir === 'left' ? '<' : '>';
            $left_label = $range['left_label'] ?? '';
            $right_label = $range['right_label'] ?? '';
            ?>
            <?php if ($left_label || $right_label): ?>
              <div class="pref-range">
                <span><?php echo esc_html($left_label); ?></span>
                <span class="pref-range-indicator" data-direction="<?php echo esc_attr($dir); ?>" aria-hidden="true"><?php echo esc_html($symbol); ?></span>
                <span><?php echo esc_html($right_label); ?></span>
              </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </div>
</div>