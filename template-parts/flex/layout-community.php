<?php
$title               = get_sub_field('title') ?: 'TaleSwap';
$heading             = get_sub_field('heading') ?: __('Community', 'projecttheme');
$announcement        = get_sub_field('announcement') ?: __('Events coming soon!', 'projecttheme');
$social_prompt       = get_sub_field('social_prompt') ?: __('Check out our social media:', 'projecttheme');
$background_image    = get_sub_field('background_image');
$left_illustration   = get_sub_field('left_illustration');
$right_illustration  = get_sub_field('right_illustration');
$social_links = [
  [
    'label' => 'YouTube',
    'image' => 'youtube.svg',
    'link'  => get_sub_field('youtube_link'),
  ],
  [
    'label' => 'Instagram',
    'image' => 'instagram.svg',
    'link'  => get_sub_field('instagram_link'),
  ],
  [
    'label' => 'Facebook',
    'image' => 'facebook.svg',
    'link'  => get_sub_field('facebook_link'),
  ],
];
?>
<div class="about-us-section community-about-layout">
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

  <div class="about-us-content community-about-content">
    <?php if ($title): ?>
      <h1 class="about-us-title"><?php echo str_replace('Swap', '<span>Swap</span>', esc_html($title)); ?></h1>
    <?php endif; ?>
    <?php if ($heading): ?>
      <h2 class="community-about-heading"><?php echo esc_html($heading); ?></h2>
    <?php endif; ?>
    <?php if ($announcement): ?>
      <p class="community-about-announcement"><?php echo esc_html($announcement); ?></p>
    <?php endif; ?>
    <?php if ($social_prompt): ?>
      <p class="community-about-prompt"><?php echo esc_html($social_prompt); ?></p>
    <?php endif; ?>

    <nav class="community-about-socials" aria-label="<?php esc_attr_e('Social media', 'projecttheme'); ?>">
      <?php foreach ($social_links as $social): ?>
        <?php
        $link = $social['link'];
        $url  = is_array($link) ? ($link['url'] ?? '') : '';
        $target = is_array($link) && !empty($link['target']) ? $link['target'] : '_self';
        ?>
        <?php if ($url): ?>
          <a href="<?php echo esc_url($url); ?>" target="<?php echo esc_attr($target); ?>" aria-label="<?php echo esc_attr($social['label']); ?>"<?php if ($target === '_blank'): ?> rel="noopener noreferrer"<?php endif; ?>>
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $social['image']); ?>" alt="" loading="lazy" decoding="async">
          </a>
        <?php else: ?>
          <span aria-hidden="true">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $social['image']); ?>" alt="" loading="lazy" decoding="async">
          </span>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </div>
</div>
