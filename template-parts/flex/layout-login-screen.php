<?php
$title = get_sub_field('title') ?: __('Login here', 'projecttheme');
$subtitle = get_sub_field('subtitle') ?: __('Welcome back! you’ve been missed', 'projecttheme');
$button_text = get_sub_field('button_text') ?: __('Sign in', 'projecttheme');
$lost_password_link = get_sub_field('lost_password_link');
$lost_password_url = is_array($lost_password_link) && !empty($lost_password_link['url'])
  ? $lost_password_link['url']
  : wp_lostpassword_url();
$lost_password_label = is_array($lost_password_link) && !empty($lost_password_link['title'])
  ? $lost_password_link['title']
  : __('Forgot your password?', 'projecttheme');
$login_error = isset($_GET['login_error'])
  && is_string($_GET['login_error'])
  && wp_unslash($_GET['login_error']) === '1';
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

    <?php if ($login_error): ?>
      <p class="login-screen-error" role="alert"><?php esc_html_e('The username or password is incorrect.', 'projecttheme'); ?></p>
    <?php endif; ?>

    <form class="login-screen-form" name="loginform" action="<?php echo esc_url(get_permalink()); ?>" method="post">
      <?php wp_nonce_field('projecttheme_login', 'projecttheme_login_nonce'); ?>
      <input type="hidden" name="projecttheme_frontend_login" value="1">

      <label class="screen-reader-text" for="projecttheme-user-login"><?php esc_html_e('Username', 'projecttheme'); ?></label>
      <input id="projecttheme-user-login" class="login-screen-input" type="text" name="log" value="" placeholder="<?php esc_attr_e('Username', 'projecttheme'); ?>" autocomplete="username" required>

      <label class="screen-reader-text" for="projecttheme-user-password"><?php esc_html_e('Password', 'projecttheme'); ?></label>
      <input id="projecttheme-user-password" class="login-screen-input" type="password" name="pwd" value="" placeholder="<?php esc_attr_e('Password', 'projecttheme'); ?>" autocomplete="current-password" required>

      <div class="login-screen-lost-password">
        <a href="<?php echo esc_url($lost_password_url); ?>">
          <?php echo esc_html($lost_password_label); ?>
        </a>
      </div>

      <button class="btn-primary login-screen-submit" type="submit">
        <?php echo esc_html($button_text); ?>
      </button>
    </form>
  </div>
</div>
