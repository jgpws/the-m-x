/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

(function ($, api) {
  api.bind("preview-ready", function () {
    // begins preview-ready

    // Site title and description.
    api("blogname", function (value) {
      value.bind(function (to) {
        $(".site-title a").text(to);
        $(".wp-block-site-title a").text(to);
      });
    });

    api("blogdescription", function (value) {
      value.bind(function (to) {
        $(".site-description").text(to);
        $(".wp-block-site-tagline").text(to);
      });
    });

    // Layouts

    // Sidebars
    function updateSidebarState(classMap, to) {
      const allClasses = Object.values(classMap).filter(Boolean);
      document.body.classList.remove(...allClasses);

      if (Object.prototype.hasOwnProperty.call(classMap, to) && classMap[to]) {
        document.body.classList.add(classMap[to]);
      }

      // Target the sidebar container (.widget-area)
      const sidebar = document.querySelector(".widget-area");
      if (sidebar) {
        if ("left" === to || "right" === to) {
          sidebar.classList.remove("hide");
          sidebar.style.maxHeight = "";
        } else {
          sidebar.classList.add("hide");
        }
      }
    }

    // Standard Site Sidebar Setting
    const standarSidebarMap = {
      overlay: "sidebar-overlay", // Default
      right: "sidebar-right",
      left: "sidebar-left",
      none: "",
    };

    api("the_mx_sidebar_layout", function (value) {
      value.bind(function (to) {
        const isWooCommerce =
          document.body.classList.contains("woocommerce") ||
          document.body.classList.contains("woocommerce-page");

        if (!isWooCommerce) {
          updateSidebarState(standarSidebarMap, to);
        }
      });
    });

    // WooCommerce Sidebar Setting
    const wcSidebarMap = {
      right: "wc-sidebar-right",
      left: "wc-sidebar-left",
      none: "",
    };

    api("the_mx_wc_sidebar_layout", function (value) {
      value.bind(function (to) {
        const isWooCommerce =
          document.body.classList.contains("woocommerce") ||
          document.body.classList.contains("woocommerce-page");

        if (isWooCommerce) {
          updateSidebarState(wcSidebarMap, to);
        }
      });
    });

    // Posts
    const layoutClassMap = {
      centered: "centered",
      wide: "wide",
      full: "content-full-width",
      twobytwo: "two-by-two",
      imagegrid: "imagegrid",
    };

    const allLayoutClasses = Object.values(layoutClassMap);

    api("the_mx_layout", function (value) {
      value.bind(function (to) {
        document.body.classList.remove(...allLayoutClasses);
        if (Object.prototype.hasOwnProperty.call(layoutClassMap, to)) {
          document.body.classList.add(layoutClassMap[to]);
        }
      });
    });

    // Galleries
    api("the_mx_single_slider", (value) => {
      value.bind((to) => {
        const isSingular = document.body.classList.contains("wp-singular");
        if (!isSingular) {
          return;
        }

        if (to) {
          document.body.classList.add("slider");
          window.theMx?.gallerySlider?.init();
          window.theMx?.galleryAnimations?.init();
        } else {
          document.body.classList.remove("slider");
          window.theMx?.gallerySlider?.destroy();
        }
      });
    });

    // Header text color.
    api("header_textcolor", function (value) {
      value.bind(function (to) {
        if ("blank" === to) {
          $(".site-branding-text").css({
            clip: "rect(1px, 1px, 1px, 1px)",
            position: "absolute",
          });
        } else {
          $(".site-branding-text").css({
            clip: "auto",
            position: "relative",
          });
          $(".site-title a, .site-description").css({
            color: to,
          });
        }
      });
    });

    // Hero text colors
    api("the_mx_herotext_color", function (value) {
      value.bind(function (to) {
        if ("white" === to) {
          $("#custom-header .hero-widgets-wrap .widget").css({
            color: "rgba(255, 255, 255, 0.87)",
          });
        } else {
          $("#custom-header .hero-widgets-wrap .widget").css({
            color: "rgba(0, 0, 0, 0.87)",
          });
        }
      });
    });

    // Hero text alignment
    api("the_mx_herotext_alignment", function (value) {
      value.bind(function (to) {
        var windowWidth = $(window).width();
        if ("left" === to) {
          $("#custom-header .hero-widgets-wrap").css({
            "margin-left": "0",
            "margin-right": "0",
          });
          $("#custom-header .hero-widgets-wrap .widget").css({
            "text-align": "left",
          });
          $("#custom-header .hero-widgets-wrap .widget-title").css({
            "margin-left": "0",
            "text-align": "left",
          });

          if (windowWidth >= 768) {
            $("#custom-header .hero-widgets-wrap").css({
              "margin-left": "2.5%",
              "margin-right": "47.5%",
            });
          }

          if (windowWidth >= 1280) {
            $("#custom-header .hero-widgets-wrap").css({
              "margin-left": "3%",
              "margin-right": "64%",
            });
          }
        } else if ("right" === to) {
          $("#custom-header .hero-widgets-wrap").css({
            "margin-left": "0",
            "margin-right": "0",
          });
          $("#custom-header .hero-widgets-wrap .widget").css({
            "text-align": "left",
          });
          $("#custom-header .hero-widgets-wrap .widget-title").css({
            "margin-left": "0",
            "text-align": "left",
          });

          if (windowWidth >= 768) {
            $("#custom-header .hero-widgets-wrap").css({
              "margin-left": "47.5%",
              "margin-right": "2.5%",
            });
          }

          if (windowWidth >= 1280) {
            $("#custom-header .hero-widgets-wrap").css({
              "margin-left": "64%",
              "margin-right": "3%",
            });
          }
        } else {
          $("#custom-header .hero-widgets-wrap .widget-title").css({
            "text-align": "center",
          });

          if (windowWidth >= 768) {
            $("#custom-header .hero-widgets-wrap").css({
              "margin-left": "25%",
              "margin-right": "25%",
            });
          }

          if (windowWidth >= 1280) {
            $("#custom-header .hero-widgets-wrap").css({
              "margin-left": "33.3%",
              "margin-right": "33.3%",
            });
          }
        }
      });
    });

    // Color Schemes
    const keysMap = [
      { varName: "--background-color", setting: "background_color" },
      { varName: "--base", setting: "the_mx_base" },
      { varName: "--primary-color-pale", setting: "the_mx_primary_5" },
      { varName: "--primary-color-light", setting: "the_mx_primary_4" },
      { varName: "--primary-color", setting: "the_mx_primary_1" },
      { varName: "--primary-color-dark", setting: "the_mx_primary_2" },
      { varName: "--primary-color-darker", setting: "the_mx_primary_3" },
      { varName: "--accent-color", setting: "the_mx_accent_1" },
      { varName: "--accent-color-dark", setting: "the_mx_accent_2" },
      { varName: "--accent-color-darker", setting: "the_mx_accent_3" },
      {
        varName: "--wp--preset--color--primary-200",
        setting: "the_mx_primary_4",
      },
      {
        varName: "--wp--preset--color--primary-500",
        setting: "the_mx_primary_1",
      },
      {
        varName: "--wp--preset--color--primary-700",
        setting: "the_mx_primary_2",
      },
      {
        varName: "--wp--preset--color--primary-900",
        setting: "the_mx_primary_3",
      },
      {
        varName: "--wp--preset--color--accent-500",
        setting: "the_mx_accent_1",
      },
      {
        varName: "--wp--preset--color--accent-700",
        setting: "the_mx_accent_2",
      },
      {
        varName: "--wp--preset--color--accent-900",
        setting: "the_mx_accent_3",
      },
    ];

    keysMap.forEach(function (item) {
      if (api.has(item.setting)) {
        api(item.setting, function (setting) {
          setting.bind(function (newColor) {
            document.documentElement.style.setProperty(
              item.varName,
              newColor,
              "important"
            );
          });
        });
      }
    });
  }); // Ends preview-ready
})(jQuery, wp.customize);
