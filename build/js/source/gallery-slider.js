/**
 * File gallery-slider.js.
 *
 * Handles automated and interactive gallery sliders on single posts, pages and custom post types.
 */
(function () {
  "use strict";

  // Supports up to five galleries

  const MAX_GALLERIES = 5;
  const SLIDE_INTERVAL_MS = 5000;
  let activeIntervals = [];

  const CONTROLS_HTML = `
<div class="slider-button-panel">
  <button type="button" class="slider-previous" aria-label="Previous slide" disabled>
    <i class="material-icons" aria-hidden="true">skip_previous</i>
  </button>
  <button type="button" class="slider-startshow" aria-label="Play slideshow">
    <i class="material-icons" aria-hidden="true">play_arrow</i>
  </button>
  <button type="button" class="slider-next" aria-label="Next slide">
    <i class="material-icons" aria-hidden="true">skip_next</i>
  </button>
</div>
`;

  function initGallerySlider(gallery, counter) {
    // Support classic galleries, block galleries
    const slides = gallery.querySelectorAll(".gallery-item, .wp-block-image");

    if (!slides.length) {
      return;
    }

    // Make gallery focusable as a carousel region for keyboard navigation
    gallery.setAttribute("role", "region");
    gallery.setAttribute("aria-roledescription", "carousel");
    gallery.setAttribute("aria-label", "Image gallery");
    gallery.setAttribute("tabindex", "0");

    // Activate the first slide / set the rest to inert
    slides.forEach((slide, i) => {
      const isFirst = i === 0;
      slide.classList.toggle("is-active", isFirst);
      slide.inert = !isFirst;
    });

    // Insert controls directly after the gallery
    gallery.insertAdjacentHTML(
      "afterend",
      `${CONTROLS_HTML}<p class="screen-reader-text slider-status" aria-live="polite" aria-atomic="true">Slide 1 of ${slides.length}</p>`
    );
    const panel = gallery.nextElementSibling;
    const statusEl = panel.nextElementSibling;
    const prevBtn = panel.querySelector(".slider-previous");
    const nextBtn = panel.querySelector(".slider-next");
    const playBtn = panel.querySelector(".slider-startshow");

    let isPlaying = false;
    let slideInterval = null;

    // Disable next button immediately if there is only 1 slide
    if (slides.length <= 1) {
      nextBtn.disabled = true;
      playBtn.disabled = true;
    }

    function updateNavButtons(index) {
      prevBtn.disabled = index <= 0;
      nextBtn.disabled = index >= slides.length - 1;
    }

    function goToSlide(targetIndex) {
      const currentIndex = counter.value();
      if (currentIndex === targetIndex) {
        return;
      }

      // Notify animations.js (if loaded) before/during the class swap
      gallery.dispatchEvent(
        new CustomEvent("theMx:slideChange", {
          detail: {
            fromIndex: currentIndex,
            toIndex: targetIndex,
          },
        })
      );

      if (slides[currentIndex]) {
        slides[currentIndex].classList.remove("is-active");
        slides[currentIndex].inert = true;
      }

      counter.set(targetIndex);

      if (slides[targetIndex]) {
        slides[targetIndex].classList.add("is-active");
        slides[targetIndex].inert = false;
      }

      if (statusEl && !isPlaying) {
        statusEl.textContent = `Slide ${targetIndex + 1} of ${slides.length}`;
      }

      if (!isPlaying) {
        updateNavButtons(targetIndex);
      }
    }

    function pauseShow() {
      isPlaying = false;
      clearInterval(slideInterval);
      playBtn.innerHTML =
        '<i class="material-icons" aria-hidden="true">play_arrow</i>';
      playBtn.setAttribute("aria-label", "Play slideshow");
      updateNavButtons(counter.value());

      if (statusEl) {
        statusEl.textContent = `Slide ${counter.value() + 1} of ${
          slides.length
        }`;
      }
    }

    function startShow() {
      // If starting from the last slide, reset to the beginning first
      if (counter.value() >= slides.length - 1) {
        goToSlide(0);
      }

      isPlaying = true;
      prevBtn.disabled = true;
      nextBtn.disabled = true;
      playBtn.innerHTML =
        '<i class="material-icons" aria-hidden="true">pause</i>';
      playBtn.setAttribute("aria-label", "Pause slideshow");

      slideInterval = window.setInterval(() => {
        const nextIndex = counter.value() + 1;

        if (nextIndex < slides.length) {
          goToSlide(nextIndex);

          // Stop automatically when reaching the final slide
          if (nextIndex === slides.length - 1) {
            pauseShow();
          }
        } else {
          goToSlide(0);
          pauseShow();
        }
      }, SLIDE_INTERVAL_MS);

      activeIntervals.push(slideInterval);
    }

    // Event Listeners
    nextBtn.addEventListener("click", () => {
      const current = counter.value();
      if (current < slides.length - 1) {
        goToSlide(current + 1);
      }
    });

    prevBtn.addEventListener("click", () => {
      const current = counter.value();
      if (current > 0) {
        goToSlide(current - 1);
      }
    });

    playBtn.addEventListener("click", () => {
      if (isPlaying) {
        pauseShow();
      } else {
        startShow();
      }
    });

    const handleKeydown = (event) => {
      if (isPlaying) {
        return;
      }

      if (event.key === "ArrowRight") {
        const current = counter.value();
        if (current < slides.length - 1) {
          event.preventDefault();
          goToSlide(current + 1);
        }
      } else if (event.key === "ArrowLeft") {
        const current = counter.value();
        if (current > 0) {
          event.preventDefault();
          goToSlide(current - 1);
        }
      }
    };

    gallery._handleKeydown = handleKeydown;
    gallery.addEventListener("keydown", handleKeydown);
    panel.addEventListener("keydown", handleKeydown);
  }

  function initAllSliders() {
    // Clean up any existing panels/classes first so re-running init() never duplicates controls
    destroyAllSliders();

    const galleries = document.querySelectorAll(
      ".wp-singular.slider .gallery, .wp-singular.slider .wp-block-gallery"
    );

    if (!window.theMx?.makeCounter) {
      return;
    }

    galleries.forEach((gallery, index) => {
      // Hide any galleries beyond the maximum limit of 5
      if (index >= MAX_GALLERIES) {
        gallery.classList.add("hide");
        return;
      }

      const counter = window.theMx.makeCounter();
      window.theMx.counters.push(counter);
      initGallerySlider(gallery, counter);
    });
  }

  function destroyAllSliders() {
    // Clear any running slideshow timers
    activeIntervals.forEach((id) => clearInterval(id));
    activeIntervals = [];

    // Remove all dynamically injected button panels
    document
      .querySelectorAll(".slider-button-panel, .slider-status")
      .forEach((el) => {
        el.remove();
      });

    // Reset gallery attributes, keydown listeners, and slide states
    document
      .querySelectorAll(".gallery, .wp-block-gallery")
      .forEach((gallery) => {
        gallery.classList.remove("hide");
        gallery.removeAttribute("role");
        gallery.removeAttribute("aria-roledescription");
        gallery.removeAttribute("aria-label");
        gallery.removeAttribute("tabindex");

        if (gallery._handleKeydown) {
          gallery.removeEventListener("keydown", gallery._handleKeydown);
          delete gallery._handleKeydown;
        }

        gallery
          .querySelectorAll(".gallery-item, .wp-block-image")
          .forEach((slide) => {
            slide.classList.remove("is-active", "is-leaving");
            slide.inert = false;
          });
      });

    // Reset shared counters
    if (window.theMx) {
      window.theMx.counters = [];
    }
  }

  window.theMx = window.theMx || {};
  window.theMx.gallerySlider = {
    init: initAllSliders,
    destroy: destroyAllSliders,
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initAllSliders);
  } else {
    initAllSliders();
  }
})();
