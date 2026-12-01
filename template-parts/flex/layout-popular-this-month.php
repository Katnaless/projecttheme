<?php
$title = get_sub_field('title');
$cta   = get_sub_field('cta');
$book_offset = get_row_layout() === 'all_time_favourites' ? 10 : 0;
$book_limit = get_row_layout() === 'popular_this_month' ? 5 : 10;
$count = 0;
?>
<div class="popular-this-month-content">
  <?php if ($title): ?>
    <h2 class="popular-title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if (have_rows('book_list', 'option')): ?>
    <?php while ($book_offset > 0 && have_rows('book_list', 'option')): the_row(); $book_offset--; endwhile; ?>
    <?php if (have_rows('book_list', 'option')): ?>
      <div class="books-grid">
        <?php while (have_rows('book_list', 'option') && $count < $book_limit): the_row(); ?>
          <?php
          $cover  = get_sub_field('book_cover');
          $book_title  = get_sub_field('book_title');
          $book_author = get_sub_field('book_author');
          $cover_url = is_array($cover) ? ($cover['sizes']['medium_large'] ?? $cover['url'] ?? '') : '';
          ?>
          <article class="book-card">
            <?php if ($cover_url): ?>
              <div class="book-cover-wrapper">
                <img src="<?php echo esc_url($cover_url); ?>" alt="<?php echo esc_attr($book_title ?: __('Book cover', 'projecttheme')); ?>" loading="lazy" decoding="async">
              </div>
            <?php endif; ?>

            <?php if ($book_title): ?>
              <h3 class="book-title"><?php echo esc_html($book_title); ?></h3>
            <?php endif; ?>
            <?php if ($book_author): ?>
              <p class="book-author"><?php echo esc_html($book_author); ?></p>
            <?php endif; ?>
          </article>
          <?php
          $count++;
        endwhile;
        ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <?php if (is_array($cta) && !empty($cta['url'])): ?>
    <div class="popular-cta">
      <a class="btn-primary" href="<?php echo esc_url($cta['url']); ?>" target="<?php echo esc_attr(!empty($cta['target']) ? $cta['target'] : '_self'); ?>">
        <?php echo esc_html($cta['title'] ?: __('Browse More', 'projecttheme')); ?>
      </a>
    </div>
  <?php endif; ?>
</div>
