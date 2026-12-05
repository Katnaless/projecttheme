<?php
$heading = get_sub_field('listing_heading') ?: __('Create a listing', 'projecttheme');
$publish_text = get_sub_field('publish_button_text') ?: __('Publish listing', 'projecttheme');
$errors = [];
$listing_success = false;
$listing_values = [
  'title' => '',
  'author' => '',
  'genre' => '',
  'language' => 'English',
  'length' => '',
  'condition' => '',
  'description' => '',
  'swap_duration' => 'short-term',
  'swap_type' => 'in-person',
  'shipping' => '',
  'wishlist' => '',
];
$submitted_token = isset($_POST['listing_request_token']) && is_string($_POST['listing_request_token'])
  ? sanitize_text_field(wp_unslash($_POST['listing_request_token']))
  : '';
$submission_key = $submitted_token !== ''
  ? 'projecttheme_listing_submission_' . get_current_user_id() . '_' . hash('sha256', $submitted_token)
  : '';

if ($submission_key && get_transient($submission_key)) {
  $listing_success = true;
}

if (
  !$listing_success
  && isset($_SERVER['REQUEST_METHOD'])
  && $_SERVER['REQUEST_METHOD'] === 'POST'
  && isset($_POST['projecttheme_listing_action'])
) {
  $text_fields = ['title', 'author', 'genre', 'language', 'condition', 'swap_duration', 'swap_type', 'shipping', 'wishlist'];
  foreach ($text_fields as $field) {
    $post_key = 'listing_' . $field;
    if (isset($_POST[$post_key]) && is_scalar($_POST[$post_key])) {
      $listing_values[$field] = sanitize_text_field(wp_unslash($_POST[$post_key]));
    }
  }
  if (isset($_POST['listing_length']) && is_scalar($_POST['listing_length'])) {
    $listing_values['length'] = sanitize_text_field(wp_unslash($_POST['listing_length']));
  }
  if (isset($_POST['listing_description']) && is_scalar($_POST['listing_description'])) {
    $listing_values['description'] = sanitize_textarea_field(wp_unslash($_POST['listing_description']));
  }

  if (
    !isset($_POST['listing_book_nonce'])
    || !is_string($_POST['listing_book_nonce'])
    || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['listing_book_nonce'])), 'projecttheme_listing_book')
  ) {
    $errors[] = __('Your session could not be verified. Please try again.', 'projecttheme');
  } elseif ($submitted_token === '') {
    $errors[] = __('The listing form expired. Please try again.', 'projecttheme');
  } elseif (!is_user_logged_in()) {
    $errors[] = __('Please sign in before publishing a listing.', 'projecttheme');
  } elseif (!function_exists('get_field') || !function_exists('update_field')) {
    $errors[] = __('The book library is unavailable right now. Please try again later.', 'projecttheme');
  } else {
    foreach ([
      'title' => __('Please enter a book title.', 'projecttheme'),
      'author' => __('Please enter the author.', 'projecttheme'),
      'genre' => __('Please enter the genre.', 'projecttheme'),
      'language' => __('Please enter the language.', 'projecttheme'),
      'condition' => __('Please describe the book condition.', 'projecttheme'),
    ] as $field => $message) {
      if ($listing_values[$field] === '') {
        $errors[] = $message;
      }
    }

    if (!ctype_digit($listing_values['length']) || (int) $listing_values['length'] < 1) {
      $errors[] = __('Please enter the book length in pages.', 'projecttheme');
    }

    if (!in_array($listing_values['swap_duration'], ['long-term', 'short-term', 'permanent'], true)) {
      $errors[] = __('Please select a valid swap duration.', 'projecttheme');
    }

    if (!in_array($listing_values['swap_type'], ['in-person', 'shipping'], true)) {
      $errors[] = __('Please select a valid swap type.', 'projecttheme');
    }

    if (
      !isset($_FILES['listing_cover']['name'])
      || !is_string($_FILES['listing_cover']['name'])
      || $_FILES['listing_cover']['name'] === ''
    ) {
      $errors[] = __('Please choose a cover photo.', 'projecttheme');
    } elseif (
      !isset($_FILES['listing_cover']['error'], $_FILES['listing_cover']['tmp_name'])
      || (int) $_FILES['listing_cover']['error'] !== UPLOAD_ERR_OK
      || !is_string($_FILES['listing_cover']['tmp_name'])
    ) {
      $errors[] = __('The cover photo could not be uploaded. Please try again.', 'projecttheme');
    } else {
      $cover_type = wp_check_filetype_and_ext($_FILES['listing_cover']['tmp_name'], $_FILES['listing_cover']['name']);
      if (!isset($cover_type['type']) || !in_array($cover_type['type'], ['image/jpeg', 'image/png'], true)) {
        $errors[] = __('Please upload a JPG or PNG cover photo.', 'projecttheme');
      }
    }

    if (empty($errors)) {
      require_once ABSPATH . 'wp-admin/includes/file.php';
      require_once ABSPATH . 'wp-admin/includes/image.php';
      require_once ABSPATH . 'wp-admin/includes/media.php';

      $cover_id = media_handle_upload('listing_cover', 0);

      if (is_wp_error($cover_id)) {
        $errors[] = $cover_id->get_error_message();
      } else {
        $books = get_field('book_list', 'option');
        if (!is_array($books)) {
          $books = [];
        }

        $books[] = [
          'book_cover' => $cover_id,
          'book_title' => $listing_values['title'],
          'book_author' => $listing_values['author'],
          'book_owner' => get_current_user_id(),
          'book_genre' => $listing_values['genre'],
          'book_language' => $listing_values['language'],
          'book_length' => (int) $listing_values['length'],
          'book_condition' => $listing_values['condition'],
          'book_description' => $listing_values['description'],
          'book_swap_duration' => $listing_values['swap_duration'],
          'book_swap_type' => $listing_values['swap_type'],
          'book_shipping' => $listing_values['shipping'],
          'book_wishlist_match' => $listing_values['wishlist'],
        ];

        if (update_field('field_6afb2551f3a24', $books, 'option')) {
          set_transient($submission_key, true, DAY_IN_SECONDS);
          $listing_success = true;
        } else {
          wp_delete_attachment($cover_id, true);
          $errors[] = __('The listing could not be saved to the library. Please try again.', 'projecttheme');
        }
      }
    }
  }
}
$request_token = wp_generate_uuid4();
?>
<div class="listing-book-content">
  <h2 class="listing-book-heading"><?php echo esc_html($heading); ?></h2>

  <?php if ($listing_success): ?>
    <p class="listing-book-notice listing-book-success" role="status"><?php esc_html_e('Your book has been published to the library.', 'projecttheme'); ?></p>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="listing-book-notice listing-book-error" role="alert">
      <?php foreach ($errors as $error): ?>
        <p><?php echo esc_html($error); ?></p>
      <?php endforeach; ?>
      <?php if (!is_user_logged_in()): ?>
        <p><a href="<?php echo esc_url(wp_login_url(get_permalink())); ?>"><?php esc_html_e('Sign in', 'projecttheme'); ?></a></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form class="listing-book-form" method="post" enctype="multipart/form-data">
    <?php wp_nonce_field('projecttheme_listing_book', 'listing_book_nonce'); ?>
    <input type="hidden" name="projecttheme_listing_action" value="publish">
    <input type="hidden" name="listing_request_token" value="<?php echo esc_attr($request_token); ?>">

    <div class="listing-book-primary">
      <label class="listing-book-cover-field">
        <span class="listing-book-field-label"><?php esc_html_e('Cover photo', 'projecttheme'); ?></span>
        <span class="listing-book-cover-drop">
          <svg class="listing-book-camera" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M18.6628 5.33447C19.1439 5.33447 19.616 5.46458 20.0292 5.71102C20.4424 5.95746 20.7811 6.31105 21.0097 6.73433L21.6577 7.93421C21.8862 8.35749 22.225 8.71109 22.6382 8.95753C23.0513 9.20397 23.5235 9.33408 24.0046 9.33407H26.6674C27.3747 9.33407 28.0531 9.615 28.5532 10.115C29.0534 10.6151 29.3343 11.2933 29.3343 12.0005V23.9993C29.3343 24.7064 29.0534 25.3847 28.5532 25.8847C28.0531 26.3847 27.3747 26.6657 26.6674 26.6657H5.33241C4.62511 26.6657 3.94678 26.3847 3.44664 25.8847C2.9465 25.3847 2.66553 24.7064 2.66553 23.9993V12.0005C2.66553 11.2933 2.9465 10.6151 3.44664 10.115C3.94678 9.615 4.62511 9.33407 5.33241 9.33407H7.99529C8.47589 9.3341 8.94756 9.20428 9.36044 8.95833C9.77331 8.71239 10.112 8.35946 10.3408 7.93688L10.9929 6.73167C11.2216 6.30908 11.5604 5.95616 11.9732 5.71021C12.3861 5.46427 12.8578 5.33445 13.3384 5.33447H18.6628ZM20.0002 17.3333C20.0002 19.5422 18.2092 21.3329 15.9999 21.3329C13.7906 21.3329 11.9996 19.5422 11.9996 17.3333C11.9996 15.1244 13.7906 13.3337 15.9999 13.3337C18.2092 13.3337 20.0002 15.1244 20.0002 17.3333Z" stroke-width="2" stroke-linecap="round" stroke="#6B304D"/>
          </svg>
          <strong><?php esc_html_e('Upload cover photo', 'projecttheme'); ?></strong>
          <small><?php esc_html_e('JPG or PNG, 2:3 ratio', 'projecttheme'); ?></small>
        </span>
        <input class="listing-book-file" type="file" name="listing_cover" accept="image/jpeg,image/png" required>
      </label>

      <label class="listing-book-field listing-book-field-full">
        <span><?php esc_html_e('Title', 'projecttheme'); ?></span>
        <input type="text" name="listing_title" value="<?php echo esc_attr($listing_values['title']); ?>" placeholder="<?php esc_attr_e('The invisible life of Addie LaRue', 'projecttheme'); ?>" required>
      </label>

      <div class="listing-book-fields-grid">
        <label class="listing-book-field">
          <span><?php esc_html_e('Author', 'projecttheme'); ?></span>
          <input type="text" name="listing_author" value="<?php echo esc_attr($listing_values['author']); ?>" placeholder="<?php esc_attr_e('V.E. Schwab', 'projecttheme'); ?>" required>
        </label>

        <div class="listing-book-field custom-dropdown" data-name="listing_genre">
          <span class="listing-book-field-label"><?php esc_html_e('Genre', 'projecttheme'); ?></span>
          <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
            <span class="custom-dropdown-label"><?php echo esc_html($listing_values['genre'] ?: __('Fantasy', 'projecttheme')); ?></span>
            <span class="custom-dropdown-chevron" aria-hidden="true"></span>
          </button>
          <ul class="custom-dropdown-menu" role="listbox">
            <li class="custom-dropdown-option" data-value="Fantasy">Fantasy</li>
            <li class="custom-dropdown-option" data-value="Young Adult">Young Adult</li>
            <li class="custom-dropdown-option" data-value="Romance">Romance</li>
            <li class="custom-dropdown-option" data-value="Politics">Politics</li>
            <li class="custom-dropdown-option" data-value="Psychology">Psychology</li>
            <li class="custom-dropdown-option" data-value="Thriller">Thriller</li>
            <li class="custom-dropdown-option" data-value="True Crime">True Crime</li>
          </ul>
          <input type="hidden" name="listing_genre" value="<?php echo esc_attr($listing_values['genre'] ?: 'Fantasy'); ?>">
        </div>

        <div class="listing-book-field custom-dropdown" data-name="listing_language">
          <span class="listing-book-field-label"><?php esc_html_e('Language', 'projecttheme'); ?></span>
          <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
            <span class="custom-dropdown-label"><?php echo esc_html($listing_values['language'] ?: __('English', 'projecttheme')); ?></span>
            <span class="custom-dropdown-chevron" aria-hidden="true"></span>
          </button>
          <ul class="custom-dropdown-menu" role="listbox">
            <li class="custom-dropdown-option" data-value="German">German</li>
            <li class="custom-dropdown-option" data-value="English">English</li>
            <li class="custom-dropdown-option" data-value="Croatian">Croatian</li>
            <li class="custom-dropdown-option" data-value="Ukrainian">Ukrainian</li>
            <li class="custom-dropdown-option" data-value="Russian">Russian</li>
            <li class="custom-dropdown-option" data-value="Hungarian">Hungarian</li>
            <li class="custom-dropdown-option" data-value="Italian">Italian</li>
          </ul>
          <input type="hidden" name="listing_language" value="<?php echo esc_attr($listing_values['language'] ?: 'English'); ?>">
        </div>

        <label class="listing-book-field">
          <span><?php esc_html_e('Length', 'projecttheme'); ?></span>
          <input type="number" name="listing_length" value="<?php echo esc_attr($listing_values['length']); ?>" min="1" placeholder="384" required>
        </label>
      </div>

      <label class="listing-book-field listing-book-field-full">
        <span><?php esc_html_e('Condition', 'projecttheme'); ?></span>
        <input type="text" name="listing_condition" value="<?php echo esc_attr($listing_values['condition']); ?>" placeholder="<?php esc_attr_e('Very good, light shelf wear', 'projecttheme'); ?>" required>
      </label>

      <label class="listing-book-field listing-book-field-full">
        <span><?php esc_html_e('Description', 'projecttheme'); ?></span>
        <textarea name="listing_description" rows="4" placeholder="<?php esc_attr_e('A clean copy with a strong spine and no torn pages', 'projecttheme'); ?>"><?php echo esc_textarea($listing_values['description']); ?></textarea>
      </label>
    </div>

    <aside class="listing-book-sidebar">
      <section class="listing-book-terms">
        <h3><?php esc_html_e('Swap terms', 'projecttheme'); ?></h3>

        <div class="listing-book-field custom-dropdown" data-name="listing_swap_duration">
          <span class="listing-book-field-label"><?php esc_html_e('Swap duration', 'projecttheme'); ?></span>
          <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
            <span class="custom-dropdown-label">
              <?php
              $duration_labels = [
                'long-term' => __('Long term', 'projecttheme'),
                'short-term' => __('Short term', 'projecttheme'),
                'permanent' => __('Permanent', 'projecttheme'),
              ];
              echo esc_html($duration_labels[$listing_values['swap_duration']] ?? __('Short term', 'projecttheme'));
              ?>
            </span>
            <span class="custom-dropdown-chevron" aria-hidden="true"></span>
          </button>
          <ul class="custom-dropdown-menu" role="listbox">
            <li class="custom-dropdown-option" data-value="long-term"><?php esc_html_e('Long term', 'projecttheme'); ?></li>
            <li class="custom-dropdown-option" data-value="short-term"><?php esc_html_e('Short term', 'projecttheme'); ?></li>
            <li class="custom-dropdown-option" data-value="permanent"><?php esc_html_e('Permanent', 'projecttheme'); ?></li>
          </ul>
          <input type="hidden" name="listing_swap_duration" value="<?php echo esc_attr($listing_values['swap_duration']); ?>">
        </div>

        <fieldset class="listing-book-swap-types">
          <legend><?php esc_html_e('Swap type', 'projecttheme'); ?></legend>
          <label>
            <input type="radio" name="listing_swap_type" value="in-person" <?php checked($listing_values['swap_type'], 'in-person'); ?> required>
            <span><?php esc_html_e('In person', 'projecttheme'); ?></span>
          </label>
          <label>
            <input type="radio" name="listing_swap_type" value="shipping" <?php checked($listing_values['swap_type'], 'shipping'); ?>>
            <span><?php esc_html_e('Shipping', 'projecttheme'); ?></span>
          </label>
        </fieldset>

        <label class="listing-book-field">
          <span><?php esc_html_e('Shipping', 'projecttheme'); ?></span>
          <input type="text" name="listing_shipping" value="<?php echo esc_attr($listing_values['shipping']); ?>" placeholder="<?php esc_attr_e('Seller ships within 3 days', 'projecttheme'); ?>">
        </label>
        <label class="listing-book-field">
          <span><?php esc_html_e('Wishlist match', 'projecttheme'); ?></span>
          <input type="text" name="listing_wishlist" value="<?php echo esc_attr($listing_values['wishlist']); ?>" placeholder="<?php esc_attr_e('I also want: Caraval', 'projecttheme'); ?>">
        </label>
      </section>

      <section class="listing-book-preview" aria-live="polite">
        <h3><?php esc_html_e('Listing preview', 'projecttheme'); ?></h3>
        <div class="listing-book-preview-content">
          <div class="listing-book-preview-cover">
            <img src="" alt="" data-preview-image hidden>
            <span class="listing-book-preview-placeholder" aria-hidden="true"></span>
          </div>
          <div>
            <h4 data-preview-display="title"><?php esc_html_e('Your book title', 'projecttheme'); ?></h4>
            <p class="listing-book-preview-byline" data-preview-display="byline"><?php esc_html_e('Author · Genre · Language', 'projecttheme'); ?></p>
            <p class="listing-book-preview-details" data-preview-display="details"><?php esc_html_e('Pages · Condition · Swap duration', 'projecttheme'); ?></p>
          </div>
        </div>
      </section>

      <button class="listing-book-publish" type="submit"><?php echo esc_html($publish_text); ?></button>
      <p class="listing-book-help"><?php esc_html_e('Your listing will appear in Explore and match with readers looking for the same genre.', 'projecttheme'); ?></p>
    </aside>
  </form>
</div>