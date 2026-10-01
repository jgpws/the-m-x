(function () {
  // opens document ready function

  if (document.documentElement.getAttribute("dir") === "rtl") {
    if (window.themeAnimationSettings) {
      // Menu flips from Left to Right entry
      window.themeAnimationSettings.menuOpen = "slideInRight";
      window.themeAnimationSettings.menuClose = "slideOutRight";

      // Searchbar flips from Right to Left entry
      window.themeAnimationSettings.searchOpen = "slideInLeft";
      window.themeAnimationSettings.searchClose = "slideOutLeft";

      // Sidebar flips from Right to Left entry
      window.themeAnimationSettings.sidebarOpen = "slideInLeft";
      window.themeAnimationSettings.sidebarClose = "slideOutLeft";

      // Form Labels flip from Left to Right exit
      window.themeAnimationSettings.formLabelFadeOut = "animate__fadeOutRight";
      window.themeAnimationSettings.formLabelFadeIn = "animate__fadeInRight";
    }
  }
})();
