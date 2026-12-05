<?php

// CPT TAXONOMY

include( 'configure/cpt-taxonomy.php' );

// Utilities

include( 'configure/utilities.php' );

// CONFIG

include( 'configure/configure.php' );

// EDITOR

include( 'configure/editor.php' );

// JAVASCRIPT & CSS

include( 'configure/js-css.php' );

// SHORTCODES

include( 'configure/shortcodes.php' );

// ACF

include( 'configure/acf.php' );

// PLUGIN SETUP

include( 'configure/plugins.php' );

// HOOKS ADMIN

if(is_admin()) {
	include( 'configure/admin.php' );
}
if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'TaleSwap Library',
        'menu_title'    => 'Library',
        'menu_slug'     => 'taleswap-books',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}

function taleswap_enqueue_fonts() {
    wp_enqueue_style(
        'taleswap-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Uncial+Antiqua&display=swap',
        array(),
        null
    );
}

function projecttheme_profile_url() {
    $profile_page = get_page_by_path('profile', OBJECT, 'page');

    return $profile_page ? get_permalink($profile_page) : home_url('/profile/');
}

function projecttheme_login_page_url() {
    $login_page = get_page_by_path('login', OBJECT, 'page');

    return $login_page ? get_permalink($login_page) : home_url('/login/');
}

function projecttheme_redirect_login_error() {
    wp_safe_redirect(add_query_arg('login_error', '1', projecttheme_login_page_url()));
    exit;
}

function projecttheme_handle_frontend_login() {
    if (
        !is_page('login')
        || !isset($_SERVER['REQUEST_METHOD'])
        || $_SERVER['REQUEST_METHOD'] !== 'POST'
        || !isset($_POST['projecttheme_frontend_login'])
    ) {
        return;
    }

    if (
        !isset($_POST['projecttheme_login_nonce'])
        || !is_string($_POST['projecttheme_login_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['projecttheme_login_nonce'])), 'projecttheme_login')
    ) {
        projecttheme_redirect_login_error();
    }

    $username = isset($_POST['log']) && is_string($_POST['log'])
        ? sanitize_user(wp_unslash($_POST['log']))
        : '';
    $password = isset($_POST['pwd']) && is_string($_POST['pwd'])
        ? wp_unslash($_POST['pwd'])
        : '';

    if ($username !== 'reka' || $password === '') {
        projecttheme_redirect_login_error();
    }

    $user = wp_signon(
        [
            'user_login' => $username,
            'user_password' => $password,
            'remember' => false,
        ],
        is_ssl()
    );

    if (is_wp_error($user)) {
        projecttheme_redirect_login_error();
    }

    wp_safe_redirect(projecttheme_profile_url());
    exit;
}
add_action('template_redirect', 'projecttheme_handle_frontend_login', 1);

function projecttheme_restrict_non_profile_logins($user) {
    if (!($user instanceof WP_User)) {
        return $user;
    }

    if ($user->user_login === 'reka' || user_can($user, 'manage_options')) {
        return $user;
    }

    return new WP_Error('projecttheme_login_restricted', __('This site is not accepting other accounts.', 'projecttheme'));
}
add_filter('authenticate', 'projecttheme_restrict_non_profile_logins', 100, 1);
add_filter('pre_option_users_can_register', '__return_zero');
