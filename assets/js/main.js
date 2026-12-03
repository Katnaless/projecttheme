import './menu.js';

class General {
  constructor() {
    this.testVariable = 'script working';
    this.init();
  }

  init() {
    console.log(this.testVariable);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  new General();
  initCustomDropdowns();
  initListingBookPreview();
});

function initCustomDropdowns() {
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.custom-dropdown-trigger');
    const option = e.target.closest('.custom-dropdown-option');

    if (option) {
      const dropdown = option.closest('.custom-dropdown');
      if (!dropdown) return;

      const label = dropdown.querySelector('.custom-dropdown-label');
      const hiddenInput = dropdown.querySelector('input[type="hidden"]');

      dropdown.querySelectorAll('.custom-dropdown-option').forEach((el) => {
        el.classList.remove('is-selected');
      });
      option.classList.add('is-selected');

      if (label) {
        label.textContent = option.textContent.trim();
      }
      if (hiddenInput) {
        hiddenInput.value = option.dataset.value || option.textContent.trim();
        hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
      }

      dropdown.classList.remove('is-open');
      dropdown.querySelector('.custom-dropdown-trigger')?.setAttribute('aria-expanded', 'false');
      return;
    }

    if (trigger) {
      const dropdown = trigger.closest('.custom-dropdown');
      if (!dropdown) return;

      const willOpen = !dropdown.classList.contains('is-open');

      document.querySelectorAll('.custom-dropdown.is-open').forEach((openDd) => {
        openDd.classList.remove('is-open');
        openDd.querySelector('.custom-dropdown-trigger')?.setAttribute('aria-expanded', 'false');
      });

      if (willOpen) {
        dropdown.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
      }
      return;
    }

    document.querySelectorAll('.custom-dropdown.is-open').forEach((openDd) => {
      openDd.classList.remove('is-open');
      openDd.querySelector('.custom-dropdown-trigger')?.setAttribute('aria-expanded', 'false');
    });
  });
}

function initListingBookPreview() {
  const durationLabels = {
    'long-term': 'Long term',
    'short-term': 'Short term',
    'permanent': 'Permanent',
  };

  document.querySelectorAll('.listing-book-form').forEach((form) => {
    const preview = (key) => form.querySelector(`[data-preview-display="${key}"]`);

    const readValue = (name) => {
      const field = form.elements[name];
      return field && typeof field.value === 'string' ? field.value.trim() : '';
    };

    const readDropdownLabel = (name, fallback) => {
      const dd = form.querySelector(`.custom-dropdown[data-name="${name}"]`);
      const labelEl = dd ? dd.querySelector('.custom-dropdown-label') : null;
      const text = labelEl ? labelEl.textContent.trim() : '';
      return text || fallback;
    };

    const updatePreview = () => {
      const title = readValue('listing_title');
      const author = readValue('listing_author');
      const genre = readDropdownLabel('listing_genre', readValue('listing_genre') || 'Genre');
      const language = readDropdownLabel('listing_language', readValue('listing_language') || 'Language');
      const length = readValue('listing_length');
      const condition = readValue('listing_condition');
      const rawDuration = readValue('listing_swap_duration');
      const duration =
        durationLabels[rawDuration] ||
        readDropdownLabel('listing_swap_duration', rawDuration || 'Swap duration');

      const titleEl = preview('title');
      const bylineEl = preview('byline');
      const detailsEl = preview('details');

      if (titleEl) {
        titleEl.textContent = title || 'Your book title';
      }
      if (bylineEl) {
        bylineEl.textContent = [author || 'Author', genre, language].join(' · ');
      }
      if (detailsEl) {
        detailsEl.textContent = [
          length ? `${length} pages` : 'Pages',
          condition || 'Condition',
          `Swap duration: ${duration}`,
        ].join(' · ');
      }
    };

    form.addEventListener('input', updatePreview);
    form.addEventListener('change', updatePreview);

    const coverInput = form.querySelector('input[type="file"][name="listing_cover"]');
    const coverPreview = form.querySelector('[data-preview-image]');
    let coverObjectUrl;

    if (coverInput && coverPreview) {
      coverInput.addEventListener('change', () => {
        if (coverObjectUrl) {
          URL.revokeObjectURL(coverObjectUrl);
        }

        const file = coverInput.files && coverInput.files[0];
        coverObjectUrl = file ? URL.createObjectURL(file) : '';
        coverPreview.src = coverObjectUrl;
        coverPreview.hidden = !coverObjectUrl;
        updatePreview();
      });
    }

    updatePreview();
  });
}