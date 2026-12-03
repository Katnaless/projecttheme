import './menu.js';

class General {
	constructor() {
		this.testVariable = 'script working';
		this.init();
	}

	init() {
		// for tests purposes only
		console.log(this.testVariable);
	}
}

document.addEventListener('DOMContentLoaded', () => {
	new General();
});
document.addEventListener("click", (e) => {
  const trigger = e.target.closest(".custom-dropdown-trigger");
  const option = e.target.closest(".custom-dropdown-option");

  // Opció kiválasztása
  if (option) {
    const dropdown = option.closest(".custom-dropdown");
    const label = dropdown.querySelector(".custom-dropdown-label");
    const hiddenInput = dropdown.querySelector('input[type="hidden"]');

    dropdown.querySelectorAll(".custom-dropdown-option").forEach((el) => {
      el.classList.remove("is-selected");
    });
    option.classList.add("is-selected");

    label.textContent = option.textContent.trim();
    if (hiddenInput) {
      hiddenInput.value = option.dataset.value || option.textContent.trim();
      hiddenInput.dispatchEvent(new Event("change", { bubbles: true }));
    }

    dropdown.classList.remove("is-open");
    dropdown.querySelector(".custom-dropdown-trigger")?.setAttribute("aria-expanded", "false");
    return;
  }

  // Gomb kattintás -> adott menü nyit/csuk, többi csuk
  if (trigger) {
    const dropdown = trigger.closest(".custom-dropdown");
    const willOpen = !dropdown.classList.contains("is-open");

    document.querySelectorAll(".custom-dropdown.is-open").forEach((openDd) => {
      openDd.classList.remove("is-open");
      openDd.querySelector(".custom-dropdown-trigger")?.setAttribute("aria-expanded", "false");
    });

    if (willOpen) {
      dropdown.classList.add("is-open");
      trigger.setAttribute("aria-expanded", "true");
    }
    return;
  }

  // Kívülre kattintva minden lenyíló bezár
  document.querySelectorAll(".custom-dropdown.is-open").forEach((openDd) => {
    openDd.classList.remove("is-open");
    openDd.querySelector(".custom-dropdown-trigger")?.setAttribute("aria-expanded", "false");
  });
});

document.querySelectorAll(".listing-book-form").forEach((form) => {
  const preview = (key) => form.querySelector(`[data-preview-display="${key}"]`);
  const readValue = (name) => {
    const field = form.elements[name];
    return field ? field.value.trim() : "";
  };

  const updatePreview = () => {
    const title = readValue("listing_title");
    const author = readValue("listing_author");
    const genre = readValue("listing_genre");
    const language = readValue("listing_language");
    const length = readValue("listing_length");
    const condition = readValue("listing_condition");
    const durationField = form.elements.listing_swap_duration;
    const duration = durationField ? durationField.options[durationField.selectedIndex].text : "";

    preview("title").textContent = title || "Your book title";
    preview("byline").textContent = [author || "Author", genre || "Genre", language || "Language"].join(" · ");
    preview("details").textContent = [
      length ? `${length} pages` : "Pages",
      condition || "Condition",
      duration ? `Swap duration: ${duration}` : "Swap duration",
    ].join(" · ");
  };

  form.addEventListener("input", updatePreview);
  form.addEventListener("change", updatePreview);

  const coverInput = form.querySelector('input[type="file"][name="listing_cover"]');
  const coverPreview = form.querySelector("[data-preview-image]");
  let coverObjectUrl;

  if (coverInput && coverPreview) {
    coverInput.addEventListener("change", () => {
      if (coverObjectUrl) {
        URL.revokeObjectURL(coverObjectUrl);
      }

      const file = coverInput.files && coverInput.files[0];
      coverObjectUrl = file ? URL.createObjectURL(file) : "";
      coverPreview.src = coverObjectUrl;
      coverPreview.hidden = !coverObjectUrl;
      updatePreview();
    });
  }

  updatePreview();
});