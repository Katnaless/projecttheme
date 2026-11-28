<?php
$placeholder = get_sub_field('placeholder') ?: __('Search all books', 'projecttheme');
$action_page = get_sub_field('action_page');
$action_url  = is_array($action_page) ? ($action_page['url'] ?? '') : '';
$action_url  = $action_url ?: home_url('/explore');
?>
<form class="standalone-search" role="search" action="<?php echo esc_url($action_url); ?>" method="get">
  <label class="screen-reader-text" for="standalone-search-input"><?php echo esc_html($placeholder); ?></label>
  <input
    id="standalone-search-input"
    type="search"
    name="q"
    value="<?php echo esc_attr(get_search_query()); ?>"
    placeholder="<?php echo esc_attr($placeholder); ?>"
  >
  <button type="submit" aria-label="<?php esc_attr_e('Search', 'projecttheme'); ?>">
    <span class="standalone-search-icon" aria-hidden="true"></span>
  </button>
</form>
