/**
 * File the-mx-scripts.js.
 *
 * Extra scripts for navigation, slideshow controls, animations, etc.
 * Licenses for the scripts are GPLv3 or compatible
 */

/* Global counter variables for next/previous buttons in this file and animations.js */

window.theMx = window.theMx || {};

window.theMx.makeCounter = (initialValue = 0) => {
  let privateCounter = initialValue;

  return {
    increment: () => {
      privateCounter += 1;
    },

    decrement: () => {
      privateCounter -= 1;
    },

    set: (val) => {
      privateCounter = val;
    },

    reset: () => {
      privateCounter = initialValue;
    },

    value: () => privateCounter,
  };
};

// Populated dynamically as sliders (or other components) initialize
window.theMx.counters = [];

(function () {
  // Global variables
  var windowWidth;
  var windowHeight = window.innerHeight;
  var bodyElHeight = document.getElementsByTagName("body")[0].clientHeight;
  var headerPanel = document.getElementById("header-button-panel");
  var socialContainer = document.getElementById("menu-social");
  var menu = document.querySelector(".main-navigation ul");
  var customSubmenuButton;

  /* Functions to convert hex values to RGB values
   * http://www.javascripter.net/faq/hextorgb.htm
   */
  function hexToR(h) {
    return parseInt(cutHex(h).substring(0, 2), 16);
  }

  function hexToG(h) {
    return parseInt(cutHex(h).substring(2, 4), 16);
  }

  function hexToB(h) {
    return parseInt(cutHex(h).substring(4, 6), 16);
  }

  function cutHex(h) {
    return h.charAt(0) === "#" ? h.substring(1, 7) : h;
  }

  function headerTitleRGBA() {
    var headerTitleCss =
      "/* This CSS is added from js/the-mx-scripts */\n\n" +
      ".site-title a {\n" +
      "\tcolor: rgb(" +
      hexToR(colorScheme.headerTextColor) +
      " " +
      hexToG(colorScheme.headerTextColor) +
      " " +
      hexToB(colorScheme.headerTextColor) +
      " / 0.87);" +
      "\n}\n\n" +
      ".site-title a:hover,\n" +
      ".site-title a:focus {\n" +
      "\tcolor: #" +
      colorScheme.headerTextColor +
      ";" +
      "\n}\n\n";

    var headerTitleStyle = document.createElement("style");

    if (headerTitleStyle.styleSheet) {
      headerTitleStyle.styleSheet.cssText = headerTitleCss;
    } else {
      headerTitleStyle.appendChild(document.createTextNode(headerTitleCss));
    }
    document.getElementsByTagName("head")[0].appendChild(headerTitleStyle);
  }

  function addMobileSocialButton() {
    if (socialContainer) {
      socialContainer.insertAdjacentHTML(
        "beforebegin",
        '<button class="social-toggle" id="social-button"><i class="material-icons">&#xE7FD;</i></button>'
      );
    }
  }

  function loadInitSocialMenuState() {
    var socialToggleButton = document.getElementById("social-button");
    windowWidth = window.innerWidth;

    if (typeof socialContainer != "undefined" && socialContainer != null) {
      if (windowWidth < 768) {
        socialToggleButton.classList.remove("hide");
        socialContainer.classList.add("hide");
      } else {
        socialToggleButton.classList.add("hide");
        socialContainer.classList.remove("hide");
      }
    }
  }

  function toggleSocialPanel() {
    /* Toggle social media button panel */
    var socialToggleButton = document.getElementById("social-button");

    if (socialContainer) {
      socialToggleButton.onclick = function () {
        if (-1 !== socialContainer.className.indexOf("toggled")) {
          socialContainer.className = socialContainer.className.replace(
            " toggled",
            ""
          );
          socialContainer.classList.add("hide");
          socialContainer.setAttribute("aria-expanded", "false");
        } else {
          socialContainer.className += " toggled";
          socialContainer.classList.remove("hide");
          socialContainer.setAttribute("aria-expanded", "true");
        }
      };
    }
  }

  function socialMediaButtons() {
    /* add social media icons to links in the Social Media Icons menu */
    /* by adding specific classes to a tags with *.com strings */

    // if the container for the social icons exists
    if (document.body.contains(socialContainer)) {
      var fbLink = document.querySelector(
        '#menu-social-items li a[href*="facebook.com"]'
      );
      var twLink = document.querySelector(
        '#menu-social-items li a[href*="twitter.com"]'
      );
      var instLink = document.querySelector(
        '#menu-social-items li a[href*="instagram.com"]'
      );
      var pntLink = document.querySelector(
        '#menu-social-items li a[href*="pinterest.com"]'
      );
      var ytLink = document.querySelector(
        '#menu-social-items li a[href*="youtube.com"]'
      );
      var vimLink = document.querySelector(
        '#menu-social-items li a[href*="vimeo.com"]'
      );
      var flkLink = document.querySelector(
        '#menu-social-items li a[href*="flickr.com"]'
      );
      var gthbLink = document.querySelector(
        '#menu-social-items li a[href*="github.com"]'
      );
      var gpLink = document.querySelector(
        '#menu-social-items li a[href*="plus.google.com"]'
      );
      var tmbLink = document.querySelector(
        '#menu-social-items li a[href*="tumblr.com"]'
      );
      var wpLink = document.querySelector(
        '#menu-social-items li a[href*="wordpress.com"]'
      );
      var wpOrgLink = document.querySelector(
        '#menu-social-items li a[href*="wordpress.org"]'
      );

      if (fbLink) {
        fbLink.classList.add("ti-facebook");
      }
      if (twLink) {
        twLink.classList.add("ti-twitter-alt");
      }
      if (instLink) {
        instLink.classList.add("ti-instagram");
      }
      if (pntLink) {
        pntLink.classList.add("ti-pinterest");
      }
      if (ytLink) {
        ytLink.classList.add("ti-youtube");
      }
      if (vimLink) {
        vimLink.classList.add("ti-vimeo-alt");
      }
      if (flkLink) {
        flkLink.classList.add("ti-flickr-alt");
      }
      if (gthbLink) {
        gthbLink.classList.add("ti-github");
      }
      if (gpLink) {
        gpLink.classList.add("ti-google");
      }
      if (tmbLink) {
        tmbLink.classList.add("ti-tumblr-alt");
      }
      if (wpLink) {
        wpLink.classList.add("ti-wordpress");
      }
      if (wpOrgLink) {
        wpOrgLink.classList.add("ti-wordpress");
      }
    }
  }

  function toggleSidebar() {
    /* Toggle sidebar script */
    var container, toggleButton, sidebar, chevronLeft, chevronRight;
    //var bodyEl = document.getElementsByTagName( 'body' )[0];
    //console.log( 'body height is: ' + bodyElHeight );
    //console.log( 'window height is: ' + window.outerHeight );

    container = document.getElementById("content");
    if (!container) {
      return;
    }

    toggleButton = document.getElementById("sidebar-button");

    sidebar = document.querySelector(".sidebar-overlay .widget-area");

    // Create chevron logo elements
    chevronLeft = document.createElement("i");
    cLeftContent = document.createTextNode("chevron_left");
    chevronLeft.appendChild(cLeftContent);
    chevronLeft.classList.add("material-icons");

    chevronRight = document.createElement("i");
    cRightContent = document.createTextNode("chevron_right");
    chevronRight.appendChild(cRightContent);
    chevronRight.classList.add("material-icons");

    // Hide sidebar toggle button if menu is empty and return early.
    // first check if sidebar shows up in the theme; if the element with id #secondary exists (is contained) in the body
    if (document.body.contains(sidebar)) {
      if ("undefined" === typeof sidebar) {
        toggleButton.classList.add("hide");
        return;
      }

      sidebar.setAttribute("aria-expanded", "false");
      // Absolutely positioned sidebar flows outside of its container, adding space below the footer
      // So, the sidebar's max height is set to the same as the body.
      if (bodyElHeight > window.outerHeight) {
        //sidebar.style.maxHeight = ( bodyElHeight - window.outerHeight ) + 'px';
        sidebar.style.maxHeight = window.outerHeight + "px";
      } else {
        sidebar.style.maxHeight = bodyElHeight + "px";
      }

      // set initial menu state here, instead of CSS file, in case JavaScript is turned off in browser.
      sidebar.classList.add("hide");
      if (document.body.contains(toggleButton)) {
        toggleButton.appendChild(chevronLeft);
        toggleButton.setAttribute(
          "title",
          "Click or press Enter to open/close the sidebar."
        );

        toggleButton.onclick = function () {
          if (-1 !== container.className.indexOf("toggled")) {
            container.className = container.className.replace(" toggled", "");
            toggleButton.className = toggleButton.className.replace(
              " toggled",
              ""
            );
            toggleButton.setAttribute("aria-expanded", "false");
            sidebar.setAttribute("aria-expanded", "false");
            sidebar.classList.add("hide");
            toggleButton.appendChild(chevronLeft);
            toggleButton.removeChild(chevronRight);
          } else {
            container.className += " toggled";
            toggleButton.className += " toggled";
            toggleButton.setAttribute("aria-expanded", "true");
            sidebar.setAttribute("aria-expanded", "true");
            sidebar.classList.remove("hide");
            toggleButton.removeChild(chevronLeft);
            toggleButton.appendChild(chevronRight);
          }
        };
      }
    }
  }

  function addOverlayToSidebar() {
    /* Add a "scrim" div to the bottom of the sidebar when Overlay design is used (sidebar slides in/out) */
    const theSidebar = document.querySelector(".sidebar-overlay #secondary");

    // Exit early if sidebar or overlay stylesheet isn't present
    if (!theSidebar) {
      return;
    }

    // Inject the scrim at the bottom of #secondary
    theSidebar.insertAdjacentHTML(
      "beforeend",
      '<div class="sidebar-scrim"></div>'
    );
    const theScrim = theSidebar.querySelector(".sidebar-scrim");

    let scrimTimeout;

    function updateScrimVisibility() {
      // Check if the sidebar content is actually taller than its visible area
      const isScrollable = theSidebar.scrollHeight > theSidebar.clientHeight;

      // Check if the user has scrolled within 10px of the bottom of the sidebar
      const isAtBottom =
        theSidebar.scrollTop + theSidebar.clientHeight >=
        theSidebar.scrollHeight - 10;

      if (!isScrollable || isAtBottom) {
        theScrim.classList.add("is-hidden");
      } else {
        theScrim.classList.remove("is-hidden");
      }
    }

    function handleSidebarScroll() {
      clearTimeout(scrimTimeout);
      scrimTimeout = setTimeout(updateScrimVisibility, 100);
    }

    // Listen to the sidebar's scroll
    theSidebar.addEventListener("scroll", handleSidebarScroll);
    window.addEventListener("resize", updateScrimVisibility);

    // Run once on load to hide the scrim if there aren't enough widgets to scroll
    updateScrimVisibility();
  }

  function toggleSearchbar() {
    /* Toggle search bar with button */

    var searchToggleButton, searchField, searchContainer;

    if (document.body.contains(headerPanel)) {
      // check if headerPanel exists

      if (
        document.body.classList.contains("page-template-template-landing") ||
        document.body.classList.contains("woocommerce-page")
      ) {
        return;
      } else {
        // Create and add searchToggleButton to header button panel
        searchToggleButton = document.createElement("button");
        searchIcon = document.createElement("i");
        sIconContent = document.createTextNode("search");

        headerPanel.appendChild(searchToggleButton);
        searchToggleButton.appendChild(searchIcon);
        searchToggleButton.classList.add("search-toggle");

        searchIcon.appendChild(sIconContent);
        searchIcon.classList.add("material-icons");

        // Get the first instance of searchform (class) within .header-button-panel
        searchContainer = document
          .getElementById("header-button-panel")
          .getElementsByClassName("searchform")[0];
        toggleSearch = document
          .getElementById("header-button-panel")
          .getElementsByClassName("search-toggle")[0];
        searchField = document.getElementsByClassName("search-field")[0];

        // Set initial search field state here, instead of CSS file, in case JavaScript is turned off in browser.
        searchContainer.setAttribute("aria-expanded", "false");
        searchContainer.classList.add("hide");

        // Toggle search field
        toggleSearch.onclick = function () {
          if (-1 !== searchContainer.className.indexOf("toggled")) {
            searchContainer.className = searchContainer.className.replace(
              " toggled",
              ""
            );
            searchContainer.classList.add("hide");
            searchContainer.setAttribute("aria-expanded", "false");
          } else {
            searchContainer.className += " toggled";
            searchContainer.classList.remove("hide");
            searchContainer.setAttribute("aria-expanded", "true");
          }
        };
      }
    }
  }

  function disappearingHeader() {
    if (document.body.classList.contains("page-template-template-landing")) {
      var theHeader = document.querySelector("#masthead");

      var headroom = new Headroom(theHeader);
      headroom.init();
    }
  }

  /* For slider option in the Customizer */

  function theMXInit() {
    headerTitleRGBA();
    addMobileSocialButton();
    loadInitSocialMenuState();
    toggleSocialPanel();
    socialMediaButtons();
    toggleSidebar();
    addOverlayToSidebar();
    toggleSearchbar();
    disappearingHeader();
  }
  document.addEventListener("DOMContentLoaded", theMXInit);

  function theMXResize() {
    setTimeout(function () {
      loadInitSocialMenuState();
    }, 250);
  }
  window.addEventListener("resize", theMXResize);
})();
