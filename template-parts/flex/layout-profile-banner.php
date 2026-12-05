<?php
$background_image = get_sub_field('background_image');
$profile_photo = get_sub_field('profile_photo');
$profile_name = get_sub_field('profile_name');
$profile_rating = get_sub_field('profile_rating');
$profile_bio = get_sub_field('profile_bio');
$books_swapped = get_sub_field('books_swapped');
$member_since = get_sub_field('member_since');
?>
<div class="profile-banner-content">
  <div class="profile-banner-backdrop" aria-hidden="true">
    <?php if ($background_image): ?>
      <?php echo wp_get_attachment_image($background_image, 'full', false, ['class' => 'profile-banner-background-image', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async']); ?>
    <?php endif; ?>
  </div>

  <div class="profile-banner-card">
    <?php if ($profile_photo): ?>
      <div class="profile-banner-avatar">
        <?php echo wp_get_attachment_image($profile_photo, 'medium', false, ['alt' => $profile_name ? sprintf(__('Profile photo of %s', 'projecttheme'), $profile_name) : __('Profile photo', 'projecttheme'), 'loading' => 'lazy', 'decoding' => 'async']); ?>
      </div>
    <?php endif; ?>

    <div class="profile-banner-details">
      <?php if ($profile_name): ?>
        <h2 class="profile-banner-name"><?php echo esc_html($profile_name); ?></h2>
      <?php endif; ?>

      <?php if ($profile_rating !== '' && $profile_rating !== null): ?>
        <p class="profile-banner-rating">
          <span aria-hidden="true">★</span>
          <span><?php echo esc_html($profile_rating); ?></span>
          <span><?php esc_html_e('rating', 'projecttheme'); ?></span>
        </p>
      <?php endif; ?>

      <?php if ($profile_bio): ?>
        <p class="profile-banner-bio"><?php echo esc_html($profile_bio); ?></p>
      <?php endif; ?>
    </div>

    <dl class="profile-banner-stats">
      <?php if ($books_swapped !== '' && $books_swapped !== null): ?>
        <div class="profile-banner-stat">
          <dt><?php esc_html_e('Books swapped', 'projecttheme'); ?></dt>
          <dd><?php echo esc_html($books_swapped); ?></dd>
        </div>
      <?php endif; ?>
      <?php if ($member_since): ?>
        <div class="profile-banner-stat">
          <dt><?php esc_html_e('Member since', 'projecttheme'); ?></dt>
          <dd><?php echo esc_html($member_since); ?></dd>
        </div>
      <?php endif; ?>
    </dl>
  </div>
</div>
