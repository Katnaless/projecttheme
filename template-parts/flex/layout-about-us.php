<?php
$title           = get_sub_field('title') ?: 'TaleSwap';
$subtitle        = get_sub_field('subtitle') ?: 'Where pages meet and stories intertwine.';
$intro            = get_sub_field('intro');
$mission          = get_sub_field('mission');
$year             = get_sub_field('year') ?: gmdate('Y');
$background_image = get_sub_field('background_image');
$left_illustration = get_sub_field('left_illustration');
$right_illustration = get_sub_field('right_illustration');
?>
<div class="about-us-section">
  <?php if ($background_image): ?>
    <div class="about-us-background" aria-hidden="true">
      <?php echo wp_get_attachment_image($background_image, 'full', false, ['alt' => '', 'loading' => 'lazy', 'decoding' => 'async']); ?>
    </div>
  <?php endif; ?>

  <?php if ($left_illustration): ?>
    <div class="about-us-illustration about-us-illustration-left" aria-hidden="true">
      <?php echo wp_get_attachment_image($left_illustration, 'large', false, ['alt' => '', 'loading' => 'lazy', 'decoding' => 'async']); ?>
    </div>
  <?php endif; ?>

  <?php if ($right_illustration): ?>
    <div class="about-us-illustration about-us-illustration-right" aria-hidden="true">
      <?php echo wp_get_attachment_image($right_illustration, 'large', false, ['alt' => '', 'loading' => 'lazy', 'decoding' => 'async']); ?>
    </div>
  <?php endif; ?>

  <div class="about-us-content">
    <?php if ($title): ?>
      <h2 class="about-us-title"><?php echo str_replace('Swap', '<span>Swap</span>', esc_html($title)); ?></h2>
    <?php endif; ?>
    <?php if ($subtitle): ?>
      <p class="about-us-subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
    <?php if ($intro): ?>
      <div class="about-us-intro"><?php echo wp_kses_post($intro); ?></div>
    <?php endif; ?>
    <?php if ($mission): ?>
      <div class="about-us-mission"><?php echo wp_kses_post($mission); ?></div>
    <?php endif; ?>
    <?php if ($year): ?>
      <p class="about-us-year"><?php echo esc_html($year); ?></p>
    <?php endif; ?>
  </div>
</div>
