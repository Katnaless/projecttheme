<?php
$link      = get_sub_field('link');
$alignment = get_sub_field('alignment') ?: 'center';
?>
<div class="standalone-button standalone-button--<?php echo esc_attr($alignment); ?>">
  <?php if (is_array($link) && !empty($link['url'])): ?>
    <a
      class="btn-primary"
      href="<?php echo esc_url($link['url']); ?>"
      target="<?php echo esc_attr(!empty($link['target']) ? $link['target'] : '_self'); ?>"
    >
      <?php echo esc_html($link['title'] ?: __('Mehr erfahren', 'projecttheme')); ?>
    </a>
  <?php endif; ?>
</div>
