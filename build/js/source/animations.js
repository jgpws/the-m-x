/* Script to control animate.css */

(function () {
  // opens document ready function
  ("use strict");

  // Function to add then immediately remove animate.css classes by name
  // element = a string in quotes representing an element .class or #id; animation = animation name without animate__ prefix.
  const animateCSS = (element, animation, prefix = "animate__") =>
    new Promise((resolve, reject) => {
      const animationName = `${prefix}${animation}`;
      const node = document.querySelector(element);

      // Check if node exists on page
      if (node !== "undefined" && node !== null) {
        node.classList.add(`${prefix}animated`, animationName);

        function handleAnimationEnd(event) {
          event.stopPropagation();
          node.classList.remove(`${prefix}animated`, animationName);
          resolve("Animation ended");
        }

        node.addEventListener("animationend", handleAnimationEnd, {
          once: true,
        });
      } else {
        resolve("Node not found");
      }
    });

  // Helper function to hide elements after animation completes;
  // Use in the else part of if statement
  const hideAfterAnimation = (elementSelector, duration) => {
    const element = document.querySelector(elementSelector);
    if (!element) return;

    // Remove hide class while element is animating
    element.classList.remove("hide");

    // Ensure duration is a valid integer fallback to 1000ms
    const delay = Number.isInteger(duration) ? duration : 1000;

    // Expicitly add the hide class after the timeout completes
    setTimeout(() => {
      element.classList.add("hide");
    }, delay);
  };

  // Shared global variables
  let searchForm = document.querySelector("#header-button-panel .searchform");
  let sidebarButton = document.querySelector(".sidebar-toggle");

  let preloadDiv = document.querySelector("#loader-wrapper");
  let bodyDiv = document.querySelector("body");

  // Establish animation settings dynamically in global memory
  window.themeAnimationSettings = {
    menuOpen: "slideInLeft", // LTR default
    menuClose: "slideOutLeft",
    searchOpen: "slideInRight", // LTR default
    searchClose: "slideOutRight",
    sidebarOpen: "slideInRight", // LTR default
    sidebarClose: "slideOutRight",
    formLabelFadeOut: "animate__fadeOutLeft", // LTR default
    formLabelFadeIn: "animate__fadeInLeft",
  };

  function animateSearchbar() {
    // Search
    let searchToggleButton = document.querySelector(".search-toggle");
    let searchButton = document.querySelector(".searchform .search-icon");

    // Since the icon was dynamically created, it must be searched from a parent object via event delegation
    if (searchButton !== null) {
      searchButton.addEventListener("mouseenter", (event) => {
        if (event.target.className === "search-icon") {
          animateCSS(".search-icon .material-icons", "rubberBand");
        }
      });
    }

    // Check if search button exists on the page
    if (searchToggleButton !== null) {
      searchToggleButton.addEventListener("click", function () {
        if (searchForm.classList.contains("toggled")) {
          animateCSS(
            "#header-button-panel .searchform",
            window.themeAnimationSettings.searchOpen
          );
          animateCSS(".sidebar-toggle", "fadeInRight");
        } else {
          animateCSS(
            "#header-button-panel .searchform",
            window.themeAnimationSettings.searchClose
          );
          hideAfterAnimation("#header-button-panel .searchform", 1000);
          animateCSS(".sidebar-toggle", "fadeOutRight");
        }
      });
    }
  }

  function animateSocialMenu() {
    let socialToggleButton = document.querySelector("#social-button");
    let socialPanel = document.querySelector("#menu-social");

    if (socialToggleButton !== null) {
      socialToggleButton.addEventListener("click", function () {
        if (socialPanel.classList.contains("toggled")) {
          animateCSS("#menu-social", "slideInUp");
        } else {
          animateCSS("#menu-social", "slideOutDown");
          hideAfterAnimation("#menu-social", 1000);
        }
      });
    }
  }

  function animateSidebar() {
    // Sidebar

    if (sidebarButton !== null) {
      sidebarButton.addEventListener("click", function () {
        if (this.classList.contains("toggled")) {
          animateCSS("#secondary", window.themeAnimationSettings.sidebarOpen);
        } else {
          animateCSS("#secondary", window.themeAnimationSettings.sidebarClose);
          hideAfterAnimation("#secondary", 300);
        }
      });
    }
  }

  function initMenuAnimations() {
    const mainMenu = document.querySelector(".main-navigation");
    const hasCustomHeader = document.querySelector("#custom-header");

    // Define thresholds
    const widthThreshold = hasCustomHeader ? 1280 : 600;
    const menuButton = document.querySelector(".main-navigation .menu-toggle");
    const menuDropdownButton = document.querySelectorAll(
      ".main-navigation .menu-down-arrow"
    );

    const mobileSubmenu = document.querySelectorAll(
      "#primary-menu .nav-menu ul"
    );
    const mobileSubmenuCustom = document.querySelectorAll(".sub-menu");

    // Animation helper functions
    function fadeIn(el) {
      el.classList.add("animate__fadeInUp");
      el.classList.remove("animate__fadeOutDown");
    }

    function fadeOut(el) {
      // Leave in .toggled-submenu class while animating
      el.classList.add("animate__fadeOutDown", "toggled-submenu");
      el.classList.remove("animate__fadeInUp");
    }

    function handleMobileMenuToggle(selector, submenusList) {
      //if (window.innerWidth >= 600 || !mainMenu) return;
      if (!mainMenu) return;

      // Return early if the window width exceeds the current layout's mobile threshold
      if (window.innerWidth >= widthThreshold) return;

      const menuElement = document.querySelector(selector);
      if (!menuElement) return;

      menuElement.classList.add("animate__animated");

      const isToggled = mainMenu.classList.contains("toggled");

      if (isToggled) {
        menuElement.classList.remove("hide");
        // Read dynamic setting value
        animateCSS(selector, window.themeAnimationSettings.menuOpen);
      } else {
        animateCSS(selector, window.themeAnimationSettings.menuClose).then(
          () => {
            if (!mainMenu.classList.contains("toggled")) {
              menuElement.classList.add("hide");
            }
          }
        );
      }

      submenusList.forEach((submenu) => {
        submenu.classList.remove(
          "animate__animated",
          "animate__slideInLeft",
          "animate__slideOutLeft",
          "animate__slideInRight",
          "animate__slideOutRight"
        );
      });
    }

    // Bind desktop click events for submenus
    menuDropdownButton.forEach((button) => {
      button.addEventListener("click", () => {
        if (window.innerWidth < widthThreshold) return;

        const submenu = button.parentElement.querySelector(
          ".sub-menu, .children"
        );
        if (!submenu) return;

        submenu.classList.add("animate__animated");

        if (submenu.classList.contains("toggled-submenu")) {
          button.classList.add("rotate180");
          fadeIn(submenu);
        } else {
          button.classList.remove("rotate180");
          fadeOut(submenu);
        }
      });
    });

    // Bind mobile click events
    if (menuButton) {
      menuButton.addEventListener("click", () => {
        // Evaluate actual selectors directly via string signatures
        if (document.querySelector("#primary-menu.nav-menu")) {
          handleMobileMenuToggle("#primary-menu.nav-menu", mobileSubmenuCustom);
        }
        if (document.querySelector("#primary-menu .nav-menu")) {
          handleMobileMenuToggle("#primary-menu .nav-menu", mobileSubmenu);
        }
      });
    }
  }

  /*
   * Helper function for slide-in animation when the Navigation block menu is hidden behind a hamburger menu.
   * See the .site-header-blocks style rule in sass/media/animations.scss.
   * */

  function blockMenuAnimationHelper() {
    const containers = document.querySelectorAll(
      ".site-header-blocks .is-style-the-mx-nav .wp-block-navigation__responsive-container"
    );

    containers.forEach((container) => {
      // Track the previous state to catch the exact moment it transitions from opened to closed
      let wasOpen = container.classList.contains("is-menu-open");
      let isAnimating = false;

      const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
          if (mutation.attributeName === "class") {
            const isOpen = container.classList.contains("is-menu-open");

            // Detect when WordPress removes the 'is-menu-open' class
            if (wasOpen && !isOpen && !isAnimating) {
              isAnimating = true;

              // Check if the user's system preferences prefer reduced motion
              const prefersReducedMotion = window.matchMedia(
                "(prefers-reduced-motion: reduce)"
              ).matches;

              // Set close timeline duration to 0ms if preferred, otherwise fallback to 300ms
              const closingDuration = prefersReducedMotion ? 0 : 300;

              // Put the class back immediately to prevent layout snapping
              container.classList.add("is-menu-open", "is-closing");

              // Allow the CSS transition loop to run smoothly
              setTimeout(() => {
                container.classList.remove("is-menu-open", "is-closing");
                container.style.display = "";

                wasOpen = false;
                isAnimating = false;
              }, closingDuration); // Dynamically synchronized close
              return; // Exit early to ignore the immediate class modification
            }
            if (!isAnimating) {
              wasOpen = isOpen;
            }
          }
        });
      });

      // Configure the observer to watch for class changes on the container
      observer.observe(container, {
        attributes: true,
        attributeFilter: ["class"],
      });
    });
  }

  // Global Variables for Comments form
  let commentTextarea = document.querySelector(".comment-form-comment");
  let commentAuthor = document.querySelector(".comment-form-author");
  let commentEmail = document.querySelector(".comment-form-email");
  let commentUrl = document.querySelector(".comment-form-url");

  let commentLabel = document.querySelector(".comment-form-comment label");
  let commentAuthorLabel = document.querySelector(".comment-form-author label");
  let commentEmailLabel = document.querySelector(".comment-form-email label");
  let commentUrlLabel = document.querySelector(".comment-form-url label");

  function animateFormLabels(formElement, formLabel) {
    // Check if animations are turned on in the Customizer
    /* Animates labels inside form elements */
    // Function parameters are element objects selected with document.querySelector

    // Check if form element exists
    if (formElement && formLabel) {
      const fadeOutClass = window.themeAnimationSettings.formLabelFadeOut;
      const fadeInClass = window.themeAnimationSettings.formLabelFadeIn;

      formLabel.classList.add("animate__animated");

      formElement.addEventListener("focusin", function () {
        formLabel = this.querySelector("label");
        if (formLabel) {
          formLabel.classList.add(fadeOutClass);
          formLabel.classList.remove(fadeInClass);
        }
        formElement.classList.add("isActive");
      });

      formElement.addEventListener("focusout", function () {
        formLabel = this.querySelector("label");
        if (formLabel) {
          formLabel.classList.remove(fadeOutClass);
          formLabel.classList.add(fadeInClass);
        }
        formElement.classList.remove("isActive");
      });
    }
  }

  function animateCboxSlides() {
    /* For animations between Colorbox slides */

    let colorboxNext = document.querySelector("#cboxNext");
    let colorboxPrevious = document.querySelector("#cboxPrevious");
    let colorboxContent = document.querySelector("#cboxLoadedContent");

    if (colorboxNext !== null) {
      colorboxNext.addEventListener("click", () => {
        animateCSS("#cboxLoadedContent", "fadeIn");
      });
    }

    if (colorboxPrevious !== null) {
      colorboxPrevious.addEventListener("click", () => {
        animateCSS("#cboxLoadedContent", "fadeIn");
      });
    }
  }

  // Global variables for the slide animations
  function initGalleryAnimations() {
    const MAX_GALLERIES = 5;
    const SLIDE_INTERVAL_MS = 5000;
    const galleries = document.querySelectorAll(
      ".wp-singular.slider .gallery, .wp-singular.slider .wp-block-gallery"
    );
    const counters = window.theMx?.counters ?? [];

    // Reusable helper to apply an Animate.css class and clean up automatically
    const triggerAnimation = (element, animationClass, isLeaving = false) => {
      if (!element) {
        return;
      }

      // Remove any active animation classes before starting a new one
      element.classList.remove(
        "animate__animated",
        "animate__fadeIn",
        "animate__fadeOut",
        "is-leaving"
      );

      // Force a reflow so re-triggering the same animation works reliably
      void element.offsetWidth;

      if (isLeaving) {
        element.classList.add("is-leaving");
      }

      element.classList.add("animate__animated", animationClass);
      element.addEventListener(
        "animationend",
        () => {
          element.classList.remove(
            "animate__animated",
            animationClass,
            "is-leaving"
          );
        },
        { once: true }
      );
    };

    galleries.forEach((gallery, index) => {
      if (index >= MAX_GALLERIES || !counters[index]) {
        return;
      }

      const slides = gallery.querySelectorAll(".gallery-item, .wp-block-image");
      const panel = gallery.nextElementSibling;

      gallery.addEventListener("theMx:slideChange", (event) => {
        const { fromIndex, toIndex } = event.detail;
        triggerAnimation(slides[fromIndex], "animate__fadeOut", true);
        triggerAnimation(slides[toIndex], "animate__fadeIn", false);
      });

      if (!slides.length || !panel?.classList.contains("slider-button-panel")) {
        return;
      }
    });
  }

  window.theMx.galleryAnimations = { init: initGalleryAnimations };

  // Add .ripple class to auto-generated WordPress HTML, including menus
  // See CSS-Tricks article How to Recreate the Ripple Effect of Material Design Buttons
  // https://css-tricks.com/how-to-recreate-the-ripple-effect-of-material-design-buttons/
  let addMaterialInk = (event) => {
    const materialElement = event.currentTarget;
    const circle = document.createElement("span");
    const diameter = Math.max(
      materialElement.clientWidth,
      materialElement.clientHeight
    );
    const radius = diameter / 2;

    circle.style.width = circle.style.height = `${diameter}px`;
    circle.style.left = `${event.offsetX - radius}px`;
    circle.style.top = `${event.offsetY - radius}px`;
    circle.classList.add("ripple");

    const hadRipple = materialElement.getElementsByClassName("ripple")[0];

    if (hadRipple) {
      hadRipple.remove();
    }

    materialElement.appendChild(circle);
  };

  // Load functions if the body element has the .animate class
  if (bodyDiv.classList.contains("animate")) {
    window.addEventListener("load", () => {
      if (preloadDiv) {
        preloadDiv.style.display = "none";
      }
      bodyDiv.classList.add("animate__animated", "animate__fadeIn");

      animateSocialMenu();
      animateCboxSlides();

      const buttons = document.querySelectorAll(
        'button:not(.menu-down-arrow), input[type="button"], .wp-block-button__link, .wc-block-components-button'
      );
      const menuItems = document.querySelectorAll(
        ".main-navigation .menu-item a, .main-navigation .page_item a, .is-style-the-mx-nav .wp-block-navigation-item__content"
      );

      for (const button of buttons) {
        button.addEventListener("click", addMaterialInk);
      }

      for (const menuItem of menuItems) {
        menuItem.addEventListener("click", addMaterialInk);
      }
    });

    let socialMenuTimeout = null;

    window.addEventListener("resize", () => {
      if (socialMenuTimeout !== null) {
        clearTimeout(socialMenuTimeout);
      }

      socialMenuTimeout = setTimeout(function () {
        // Delay rendering/event so that event doesn't fire multiple times
        animateSocialMenu();
      }, 250);
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    if (document.body.classList.contains("animate")) {
      animateSearchbar();
      animateSidebar();

      animateFormLabels(commentTextarea, commentLabel);
      animateFormLabels(commentAuthor, commentAuthorLabel);
      animateFormLabels(commentEmail, commentEmailLabel);
      animateFormLabels(commentUrl, commentUrlLabel);
    }
  });

  document.addEventListener("DOMContentLoaded", initMenuAnimations);

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initGalleryAnimations);
  } else {
    initGalleryAnimations();
  }

  document.addEventListener("DOMContentLoaded", () => {
    if (bodyDiv.classList.contains("animate")) {
      blockMenuAnimationHelper();
    }
  });
})();
