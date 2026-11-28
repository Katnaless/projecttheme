<?php
$title            = get_sub_field('title') ?: __('Login here', 'projecttheme');
$subtitle         = get_sub_field('subtitle') ?: __('Welcome back! you’ve been missed', 'projecttheme');
$button_text      = get_sub_field('button_text') ?: __('Sign in', 'projecttheme');
$register_link    = get_sub_field('register_link');
$lost_password_link = get_sub_field('lost_password_link');
$social_text      = get_sub_field('social_text');
$register_url     = is_array($register_link) && !empty($register_link['url'])
  ? $register_link['url']
  : home_url('/register');
$lost_password_url = is_array($lost_password_link) && !empty($lost_password_link['url'])
  ? $lost_password_link['url']
  : wp_lostpassword_url();
$register_label = is_array($register_link) && !empty($register_link['title'])
  ? $register_link['title']
  : __('Create new account', 'projecttheme');
$lost_password_label = is_array($lost_password_link) && !empty($lost_password_link['title'])
  ? $lost_password_link['title']
  : __('Forgot your password?', 'projecttheme');
$redirect_to = is_user_logged_in() ? home_url('/') : home_url('/');
?>
<div class="login-screen-card">
  <div class="login-screen-decoration login-screen-decoration-left" aria-hidden="true">
    <span></span>
  </div>
  <div class="login-screen-decoration login-screen-decoration-right" aria-hidden="true">
    <span></span>
  </div>

  <div class="login-screen-form-wrap">
    <header class="login-screen-header">
      <h2><?php echo esc_html($title); ?></h2>
      <?php if ($subtitle): ?>
        <p><?php echo esc_html($subtitle); ?></p>
      <?php endif; ?>
    </header>

    <form class="login-screen-form" name="loginform" action="<?php echo esc_url(wp_login_url()); ?>" method="post">
      <?php wp_nonce_field('projecttheme_login', 'projecttheme_login_nonce'); ?>
      <input type="hidden" name="redirect_to" value="<?php echo esc_url($redirect_to); ?>">

      <label class="screen-reader-text" for="projecttheme-user-login"><?php esc_html_e('Email', 'projecttheme'); ?></label>
      <input id="projecttheme-user-login" class="login-screen-input" type="text" name="log" value="" placeholder="<?php esc_attr_e('Email', 'projecttheme'); ?>" autocomplete="username" required>

      <label class="screen-reader-text" for="projecttheme-user-password"><?php esc_html_e('Password', 'projecttheme'); ?></label>
      <input id="projecttheme-user-password" class="login-screen-input" type="password" name="pwd" value="" placeholder="<?php esc_attr_e('Password', 'projecttheme'); ?>" autocomplete="current-password" required>

      <div class="login-screen-lost-password">
        <a href="<?php echo esc_url($lost_password_url); ?>">
          <?php echo esc_html($lost_password_label); ?>
        </a>
      </div>

      <button class="btn-primary login-screen-submit" type="submit" name="wp-submit">
        <?php echo esc_html($button_text); ?>
      </button>
    </form>

    <a class="login-screen-register" href="<?php echo esc_url($register_url); ?>">
      <?php echo esc_html($register_label); ?>
    </a>

    <?php if ($social_text): ?>
      <p class="login-screen-social"><?php echo esc_html($social_text); ?></p>
    <?php endif; ?>
  </div>
</div>
