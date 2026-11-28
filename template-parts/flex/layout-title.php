<?php
$title       = get_sub_field('title') ?: 'TaleSwap';
$subtitle    = get_sub_field('subtitle') ?: 'Where pages meet and stories intertwine.';
$background  = get_sub_field('background_image');
$background_url = $background
  ? wp_get_attachment_image_url((int) $background, 'full')
  : '';
?>
<div class="title-component"<?php if ($background_url): ?> style="background-image: url('<?php echo esc_url($background_url); ?>');"<?php endif; ?>>
  <div class="title-component-overlay"></div>
  <div class="title-component-content">
    <?php if ($title): ?>
      <h1><?php echo esc_html($title); ?></h1>
    <?php endif; ?>
    <?php if ($subtitle): ?>
      <p><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>
</div>
