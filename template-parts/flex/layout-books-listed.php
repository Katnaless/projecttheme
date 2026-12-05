<?php
$title = get_sub_field('title') ?: __('Books Listed', 'projecttheme');
$empty_message = get_sub_field('empty_message') ?: __('You have not listed any books yet.', 'projecttheme');
$books = [];

if (is_user_logged_in() && function_exists('get_field')) {
  $all_books = get_field('book_list', 'option');
  $current_user_id = get_current_user_id();

  if (is_array($all_books)) {
    foreach ($all_books as $book) {
      if (isset($book['book_owner']) && (int) $book['book_owner'] === $current_user_id) {
        $books[] = $book;
      }
    }
  }
}
?>
<div class="popular-this-month-content books-listed-content">
  <?php if ($title): ?>
    <h2 class="popular-title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if (!is_user_logged_in()): ?>
    <p class="books-listed-empty">
      <?php
      printf(
        esc_html__('%1$s to see your listed books.', 'projecttheme'),
        '<a href="' . esc_url(wp_login_url(get_permalink())) . '">' . esc_html__('Sign in', 'projecttheme') . '</a>'
      );
      ?>
    </p>
  <?php elseif ($books): ?>
    <div class="books-grid">
      <?php foreach ($books as $book): ?>
        <?php
        $cover = $book['book_cover'] ?? '';
        $cover_id = is_array($cover) ? (int) ($cover['ID'] ?? 0) : (int) $cover;
        $book_title = $book['book_title'] ?? '';
        $book_author = $book['book_author'] ?? '';
        ?>
        <article class="book-card">
          <?php if ($cover_id): ?>
            <div class="book-cover-wrapper">
              <?php echo wp_get_attachment_image($cover_id, 'medium_large', false, ['alt' => $book_title ?: __('Book cover', 'projecttheme'), 'loading' => 'lazy', 'decoding' => 'async']); ?>
            </div>
          <?php endif; ?>
          <?php if ($book_title): ?>
            <h3 class="book-title"><?php echo esc_html($book_title); ?></h3>
          <?php endif; ?>
          <?php if ($book_author): ?>
            <p class="book-author"><?php echo esc_html($book_author); ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="books-listed-empty"><?php echo esc_html($empty_message); ?></p>
  <?php endif; ?>
</div>
