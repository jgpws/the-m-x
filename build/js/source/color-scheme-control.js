(function (root, api) {
  // Wait for the main customizer menu dashboard to mount completely
  api.bind("ready", function () {
    // Listen specifically to the theme design layout select menu dropdown
    if (api.has("the_mx_color_scheme")) {
      api("the_mx_color_scheme", function (setting) {
        // The master keys list used for setting and mapping data
        const keys = [
          "background_color",
          "the_mx_primary_1",
          "the_mx_primary_2",
          "the_mx_primary_3",
          "the_mx_primary_4",
          "the_mx_accent_1",
          "the_mx_accent_2",
          "the_mx_accent_3",
          "header_textcolor",
          "the_mx_primary_5",
          "the_mx_base",
        ];

        // Create a local cache object. On load, populate it with saved database values.
        const customColorsCache = {};
        keys.forEach(function (key) {
          if (api.has(key)) {
            customColorsCache[key] = api(key)();
          }
        });

        // Live cache watcher: If the user is actively on 'custom' and tweaks a color, update the cache.
        keys.forEach(function (key) {
          if (api.has(key)) {
            api(key, function (colorSetting) {
              colorSetting.bind(function (newColor) {
                if (setting() === "custom") {
                  customColorsCache[key] = newColor;
                }
              });
            });
          }
        });

        setting.bind(function (newScheme) {
          // If returning to 'custom', re-inject the cached values we recorded earlier.
          if (newScheme === "custom") {
            keys.forEach(function (key) {
              if (api.has(key) && customColorsCache[key]) {
                api(key).set(customColorsCache[key]);
              }
            });
            return;
          }

          if (typeof colorScheme === "undefined" || !colorScheme[newScheme]) {
            previousScheme = newScheme;
            return;
          }

          const targetSchemeColors = colorScheme[newScheme].colors;

          keys.forEach(function (key, index) {
            if (api.has(key) && targetSchemeColors[index]) {
              api(key).set(targetSchemeColors[index]);
            }
          });
        });
      });
    }
  });
})(window, wp.customize);
