/**
 * File navigation.js.
 *
 * Handles toggling the navigation menu for small screens and enables TAB key
 * navigation support for dropdown menus.
 */
(function () {
  const container = document.querySelector(".main-navigation");
  if (!container) {
    return;
  }

  const menuToggleButton = document.querySelector(".menu-toggle");
  if (!menuToggleButton) {
    return;
  }

  const mainMenu = document.querySelector(
    ".main-navigation #primary-menu ul, .main-navigation ul#primary-menu"
  );

  // Hide menu toggle button if menu is empty and return early.
  if (!mainMenu) {
    menuToggleButton.style.display = "none";
    return;
  }

  mainMenu.setAttribute("aria-expanded", "false");

  if (!mainMenu.classList.contains("nav-menu")) {
    mainMenu.className += " nav-menu";
  }

  function toggleMenu() {
    if (container.classList.contains("toggled")) {
      container.classList.remove("toggled");
      menuToggleButton.classList.remove("toggled");
      menuToggleButton.setAttribute("aria-expanded", "false");
      mainMenu.setAttribute("aria-expanded", "false");
      mainMenu.classList.add("hide");
    } else {
      container.classList.add("toggled");
      menuToggleButton.classList.add("toggled");
      menuToggleButton.setAttribute("aria-expanded", "true");
      mainMenu.setAttribute("aria-expanded", "true");
      mainMenu.classList.remove("hide");
    }
  }

  menuToggleButton.addEventListener("click", () => {
    toggleMenu();
  });

  // Get all the link elements within the menu.
  let links = mainMenu.getElementsByTagName("a");
  let subMenus = mainMenu.getElementsByTagName("ul");

  // Set menu items with submenus to aria-haspopup="true".
  for (i = 0, len = subMenus.length; i < len; i++) {
    subMenus[i].parentNode.setAttribute("aria-haspopup", "true");
  }

  // Each time a menu link is focused or blurred, toggle focus.
  for (i = 0, len = links.length; i < len; i++) {
    links[i].addEventListener("focus", toggleFocus, true);
    links[i].addEventListener("blur", toggleFocus, true);
  }

  /**
   * Sets or removes .focus class on an element.
   */
  function toggleFocus() {
    var self = this;

    // Move up through the ancestors of the current link until we hit .nav-menu.
    while (-1 === self.className.indexOf("nav-menu")) {
      // On li elements toggle the class .focus.
      if ("li" === self.tagName.toLowerCase()) {
        if (-1 !== self.className.indexOf("focus")) {
          self.className = self.className.replace(" focus", "");
        } else {
          self.className += " focus";
        }
      }

      self = self.parentElement;
    }
  }

  /**
   * Add buttons to the navigation menu for desktop widths
   */
  function addDesktopNavButtons() {
    // setup variables
    var hasChildren = document.querySelectorAll(
      ".main-navigation .page_item_has_children"
    );
    var hasChildrenLink = document.querySelectorAll(
      ".main-navigation .page_item_has_children > a"
    );
    var customHasChildren = document.querySelectorAll(
      ".main-navigation .menu-item-has-children"
    );
    var customHasChildrenLink = document.querySelectorAll(
      ".main-navigation .menu-item-has-children > a"
    );

    // For custom menus
    for (var i = 0; i < customHasChildren.length; i++) {
      //console.log( customHasChildrenLink[i].parentNode );
      //console.log( customHasChildrenLink[i] );
      // Add button HTML after each link that has the class .menu-item-has-children
      customHasChildrenLink[i].insertAdjacentHTML(
        "afterend",
        '<button class="menu-down-arrow"><i class="material-icons">arrow_drop_down</i></button>'
      );
    }

    // For page menu fallback
    for (var i2 = 0; i2 < hasChildren.length; i2++) {
      //console.log( hasChildrenLink[i2].parentNode );
      //console.log( hasChildrenLink[i2] );
      // Add button HTML after each link that has the class .page_item_has_children
      hasChildrenLink[i2].insertAdjacentHTML(
        "afterend",
        '<button class="menu-down-arrow"><i class="material-icons">arrow_drop_down</i></button>'
      );
    }
  }

  /**
   * Add click events to open and close submenus in desktop mode
   */
  function toggleSubmenuItems() {
    // loop through each element that has .sub-menu
    const submenuButtons = document.querySelectorAll(
      ".main-navigation .menu-down-arrow"
    );

    submenuButtons.forEach((button) => {
      button.addEventListener("click", () => {
        // Find the submenu adjacent to this specific button
        const submenu = button.parentElement.querySelector(
          ".sub-menu, .children"
        );

        if (!submenu) return;

        // Check the current state
        const isExpanded = button.getAttribute("aria-expanded") === "true";

        if (isExpanded) {
          // Closing the menu
          button.setAttribute("aria-expanded", "false");
          submenu.classList.remove("toggled-submenu");
        } else {
          button.setAttribute("aria-expanded", "true");
          submenu.classList.add("toggled-submenu");
        }
      });
    });
  }

  function loadInitMenuState() {
    /*const mobileMenu = document.querySelector(
      ".main-navigation #primary-menu ul"
    );
    const mobileMenuCustom = document.querySelector(
      ".main-navigation ul.nav-menu"
    );
    const mobileMenuHeroImage = document.querySelector(
      "#custom-header + .main-navigation #primary-menu ul"
    );
    const mobileMenuCustomHeroImage = document.querySelector(
      "#custom-header + .main-navigation ul.nav-menu"
    );
    const isCustomHeader = false;

    if (isCustomHeader) {
      isCustomHeader = true;

      if (window.innerWidth <= 1280) {
        if (mobileMenuHeroImage)
          mobileMenuHeroImage.setAttribute("aria-expanded", "false");
        if (mobileMenuCustomHeroImage)
          mobileMenuCustomHeroImage.setAttribute("aria-expanded", "false");
      } else {
        if (mobileMenuHeroImage)
          mobileMenuHeroImage.setAttribute("aria-expanded", "true");
        if (mobileMenuCustomHeroImage)
          mobileMenuCustomHeroImage.setAtrribute("aria-expanded", "true");
      }
    } else {
      if (window.innerWidth <= 600) {
        if (mobileMenu) mobileMenu.setAttribute("aria-expanded", "false");
        if (mobileMenuCustom)
          mobileMenuCustom.setAttribute("aria-expanded", "false");
      } else {
        if (mobileMenu) mobileMenu.setAttribute("aria-expanded", "true");
        if (mobileMenuCustom)
          mobileMenuCustom.setAttribute("aria-expanded", "true");
      }
    }*/

    // Check if a Custom Header exists in the DOM
    const hasCustomHeader = document.querySelector("#custom-header") !== null;

    // Select the menu element based on whether the custom header is present
    const menuSelector = hasCustomHeader
      ? "#custom-header + .main-navigation #primary-menu ul, #custom-header + .main-navigation ul.nav-menu"
      : ".main-navigation #primary-menu ul, .main-navigation ul.nav-menu";

    const menus = document.querySelectorAll(menuSelector);

    // Determine the media width breakpoint based on header status
    const breakpoint = hasCustomHeader ? 1280 : 600;

    // Set the correct aria-expanded value
    const isExpanded = window.innerWidth >= breakpoint ? "true" : "false";

    // Apply the attribute to any matching menus found
    menus.forEach((menu) => {
      menu.setAttribute("aria-expanded", isExpanded);
    });
  }

  function theMXNavInit() {
    addDesktopNavButtons();
    toggleSubmenuItems();
    loadInitMenuState();
  }
  document.addEventListener("DOMContentLoaded", () => {
    theMXNavInit();
  });

  let navResizeTimeout = null;

  function theMXNavResize() {
    if (navResizeTimeout !== null) {
      clearTimeout(navResizeTimeout);
    }
    navResizeTimeout = setTimeout(() => {
      loadInitMenuState();
    }, 250);
  }
  window.addEventListener("resize", theMXNavResize);
})();
