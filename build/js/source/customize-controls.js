/**
 * Scripts to alter the behavior of Customizer controls.
 */
(function () {
  wp.customize.bind("ready", function () {
    /**
     * Reusable helper to show/hide dependent Customizer controls
     * and prevent the preview iframe from resetting their active state.
     *
     * @param {string}   masterSettingId     The setting ID that controls visibility.
     * @param {string[]} dependentControlIds Array of control IDs to show/hide.
     * @param {Function} shouldShowCallback  Receives the setting value; returns boolean.
     */
    function bindControlVisibility(
      masterSettingId,
      dependentControlIds,
      shouldShowCallback
    ) {
      wp.customize(masterSettingId, function (setting) {
        dependentControlIds.forEach(function (controlId) {
          wp.customize.control(controlId, function (control) {
            // Lock the rule so preview iframe reloads don't reset active to true
            control.active.validate = function () {
              return Boolean(shouldShowCallback(setting.get()));
            };

            // Set initial state on load
            control.active.set(Boolean(shouldShowCallback(setting.get())));

            // Update instantaneously whenever the master control changes
            setting.bind(function (newVal) {
              control.active.set(Boolean(shouldShowCallback(newVal)));
            });
          });
        });
      });
    }

    // Helper for checkbox values (handles 1, "1", true vs 0, "0", "", false)
    function isChecked(val) {
      return Boolean(val) && val !== "0" && val !== "false";
    }

    bindControlVisibility(
      "the_mx_add_showmore_button",
      ["the_mx_customize_showmore_title"],
      function (val) {
        return isChecked(val);
      }
    );

    bindControlVisibility(
      "the_mx_color_scheme",
      [
        "header_textcolor",
        "background_color",
        "the_mx_base",
        "the_mx_primary_1",
        "the_mx_primary_2",
        "the_mx_primary_3",
        "the_mx_primary_4",
        "the_mx_primary_5",
        "the_mx_accent_1",
        "the_mx_accent_2",
        "the_mx_accent_3",
      ],
      function (val) {
        return val === "custom";
      }
    );

    /* Hide Header Image, Hero Image text color and alignment controls
     * when "Use Blocks/Pattern for the Header" is checked.
     */
    bindControlVisibility(
      "the_mx_block_header",
      [
        "header_image",
        "the_mx_herotext_color",
        "the_mx_herotext_alignment",
        "the_mx_homepage_only",
      ],
      function (val) {
        return !isChecked(val);
      }
    );

    /* Hide gallery column count and thumbnail limit count
     * when "Enable/Disable limiting of gallery thumbnails" is checked
     */
    bindControlVisibility(
      "the_mx_enable_gallery_limiting",
      ["the_mx_limit_gal_thumbs", "the_mx_hide_more_link"],
      function (val) {
        return isChecked(val);
      }
    );

    /* Disable Colorbox checkbox when Jetpack Carousel is active */
    wp.customize.control("the_mx_enable_colorbox", function (control) {
      if (
        typeof theMxCustomizerData !== "undefined" &&
        theMxCustomizerData.isJetpackCarouselActive
      ) {
        control.deferred.embedded.done(function () {
          const checkbox = control.container[0].querySelector(
            'input[type="checkbox"]'
          );
          if (checkbox) {
            checkbox.disabled = true;
          }
        });
      }
    });
  }); // Closes ready function
})();
