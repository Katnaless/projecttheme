<?php
$steps_heading = get_sub_field('steps_heading') ?: __('How to list a book', 'projecttheme');
$steps = get_sub_field('steps');

if (empty($steps)) {
  $steps = [
    [
      'title' => __('Add photos', 'projecttheme'),
      'text'  => __('Upload cover and condition photos so readers can see the book before they request a swap.', 'projecttheme'),
    ],
    [
      'title' => __('Describe the book', 'projecttheme'),
      'text'  => __('Add title, author, genre, language, and condition notes so members can find the right match.', 'projecttheme'),
    ],
    [
      'title' => __('Set swap terms', 'projecttheme'),
      'text'  => __('Choose a swap duration, add a match wishlist, publish your book, and you are ready to go!', 'projecttheme'),
    ],
  ];
}
?>
<section class="upload-flow-steps-section" aria-labelledby="upload-flow-steps-heading">
  <h2 id="upload-flow-steps-heading"><?php echo esc_html($steps_heading); ?></h2>
  <?php if ($steps): ?>
    <div class="upload-flow-steps">
      <?php foreach ($steps as $index => $step): ?>
        <article class="upload-flow-step">
          <span class="upload-flow-step-number"><?php echo esc_html($index + 1); ?></span>
          <?php if (!empty($step['title'])): ?>
            <h3><?php echo esc_html($step['title']); ?></h3>
          <?php endif; ?>
          <?php if (!empty($step['text'])): ?>
            <p><?php echo esc_html($step['text']); ?></p>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
