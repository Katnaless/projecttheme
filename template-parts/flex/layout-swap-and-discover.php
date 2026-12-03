<?php
$title              = get_sub_field('title') ?: __('Swap and discover books', 'projecttheme');
$intro              = get_sub_field('intro') ?: __('Choose a book you’d like to read and connect with readers', 'projecttheme');
$search_placeholder = get_sub_field('search_placeholder') ?: __('Listings', 'projecttheme');
$genres_label       = get_sub_field('genres_label') ?: __('Genres', 'projecttheme');
$length_label       = get_sub_field('length_label') ?: __('Length', 'projecttheme');
$language_label     = get_sub_field('language_label') ?: __('Language', 'projecttheme');
$duration_label     = get_sub_field('duration_label') ?: __('Swap duration', 'projecttheme');
$stats              = get_sub_field('stats');
if (empty($stats)) {
  $stats = [
    ['number' => '6,480', 'label' => __('Active books ready to swap', 'projecttheme')],
    ['number' => '284', 'label' => __('Open matches this week', 'projecttheme')],
    ['number' => '2k', 'label' => __('Readers swapping', 'projecttheme')],
  ];
}
$explore_url        = home_url('/explore');
?>
<div class="swap-discover-content">
  <header class="swap-discover-header">
    <h2><?php echo esc_html($title); ?></h2>
    <?php if ($intro): ?>
      <p><?php echo esc_html($intro); ?></p>
    <?php endif; ?>
  </header>

  <?php if (is_array($stats) && !empty($stats)): ?>
    <div class="swap-discover-stats">
      <?php foreach ($stats as $stat): ?>
        <?php if (!empty($stat['number']) || !empty($stat['label'])): ?>
          <div class="swap-discover-stat">
            <?php if (!empty($stat['number'])): ?>
              <strong><?php echo esc_html($stat['number']); ?></strong>
            <?php endif; ?>
            <?php if (!empty($stat['label'])): ?>
              <span><?php echo esc_html($stat['label']); ?></span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form class="swap-discover-filters" action="<?php echo esc_url($explore_url); ?>" method="get" role="search">
    <label class="swap-discover-search">
      <span class="screen-reader-text"><?php echo esc_html($search_placeholder); ?></span>
      <span class="swap-discover-search-icon" aria-hidden="true"></span>
      <input type="search" name="q" placeholder="<?php echo esc_attr($search_placeholder); ?>">
    </label>

    <!-- Genres -->
    <div class="swap-discover-select custom-dropdown" data-name="genre">
      <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
        <span class="custom-dropdown-label"><?php echo esc_html($genres_label); ?></span>
        <span class="custom-dropdown-chevron" aria-hidden="true"></span>
      </button>
      <ul class="custom-dropdown-menu" role="listbox">
        <li class="custom-dropdown-option" data-value="fantasy">Fantasy</li>
        <li class="custom-dropdown-option" data-value="ya">Young Adult</li>
        <li class="custom-dropdown-option" data-value="romance">Romance</li>
        <li class="custom-dropdown-option" data-value="politics">Politics</li>
        <li class="custom-dropdown-option" data-value="psychology">Psychology</li>
        <li class="custom-dropdown-option" data-value="thriller">Thriller</li>
        <li class="custom-dropdown-option" data-value="true-crime">True Crime</li>
      </ul>
      <input type="hidden" name="genre" value="">
    </div>

    <!-- Length -->
    <div class="swap-discover-select custom-dropdown" data-name="length">
      <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
        <span class="custom-dropdown-label"><?php echo esc_html($length_label); ?></span>
        <span class="custom-dropdown-chevron" aria-hidden="true"></span>
      </button>
      <ul class="custom-dropdown-menu" role="listbox">
        <li class="custom-dropdown-option" data-value="under-300">&lt;300 pages</li>
        <li class="custom-dropdown-option" data-value="300-499">300-499 pages</li>
        <li class="custom-dropdown-option" data-value="500-plus">500+ pages</li>
      </ul>
      <input type="hidden" name="length" value="">
    </div>

    <!-- Language -->
    <div class="swap-discover-select custom-dropdown" data-name="language">
      <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
        <span class="custom-dropdown-label"><?php echo esc_html($language_label); ?></span>
        <span class="custom-dropdown-chevron" aria-hidden="true"></span>
      </button>
      <ul class="custom-dropdown-menu" role="listbox">
        <li class="custom-dropdown-option" data-value="german">German</li>
        <li class="custom-dropdown-option" data-value="english">English</li>
        <li class="custom-dropdown-option" data-value="croatian">Croatian</li>
        <li class="custom-dropdown-option" data-value="ukrainian">Ukrainian</li>
        <li class="custom-dropdown-option" data-value="russian">Russian</li>
        <li class="custom-dropdown-option" data-value="hungarian">Hungarian</li>
        <li class="custom-dropdown-option" data-value="italian">Italian</li>
      </ul>
      <input type="hidden" name="language" value="">
    </div>

    <!-- Swap duration -->
    <div class="swap-discover-select custom-dropdown" data-name="duration">
      <button type="button" class="custom-dropdown-trigger" aria-expanded="false">
        <span class="custom-dropdown-label"><?php echo esc_html($duration_label); ?></span>
        <span class="custom-dropdown-chevron" aria-hidden="true"></span>
      </button>
      <ul class="custom-dropdown-menu" role="listbox">
        <li class="custom-dropdown-option" data-value="long-term">Long term</li>
        <li class="custom-dropdown-option" data-value="short-term">Short term</li>
        <li class="custom-dropdown-option" data-value="permanent">Permanent</li>
      </ul>
      <input type="hidden" name="duration" value="">
    </div>
  </form>
</div>