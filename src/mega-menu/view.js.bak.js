/**
 * Use this file for JavaScript code that you want to run in the front-end
 * on posts/pages that contain this block.
 *
 * When this file is defined as the value of the `viewScript` property
 * in `block.json` it will be enqueued on the front end of the site.
 *
 * Example:
 *
 * ```js
 * {
 *   "viewScript": "file:./view.js"
 * }
 * ```
 *
 * If you're not making any changes to this file because your project doesn't need any
 * JavaScript running in the front-end, then you should delete this file and remove
 * the `viewScript` property from `block.json`.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/#view-script
 */

/* eslint-disable no-console */
/* eslint-enable no-console */

// Theme mega menu close button: set aria-expanded to false on click (robust, supports multiple close button classes)
(function () {
  document.addEventListener("DOMContentLoaded", function () {
    const isMobile = window.matchMedia("(max-width: 768px)").matches;

    // Inject mega-menu-backdrop div after body tag
    if (!document.querySelector(".mega-menu-backdrop")) {
      var backdropDiv = document.createElement("div");
      backdropDiv.className = "mega-menu-backdrop";
      document.body.insertBefore(backdropDiv, document.body.firstChild);
    }
    const backdrop = document.querySelector(".mega-menu-backdrop");
    function updateBackdrop() {
      const anyOpen = document.querySelector(
        '.mega-menu-button[aria-expanded="true"]',
      );
      if (backdrop) {
        if (anyOpen) {
          backdrop.classList.add("active");
        } else {
          backdrop.classList.remove("active");
        }
      }
    }

    // Add hover event listeners for mega menu button (register once on DOMContentLoaded)
    // Use mouseenter/mouseleave for reliable hover tracking
    function handleMenuEnter(e) {
      var parentMenuItem = e.target.closest(".mega-menu-item");
      if (parentMenuItem && !isMobile) {
        parentMenuItem._hovering = true;
        var button = parentMenuItem.querySelector(".mega-menu-button");
        if (button && button._closeTimeout) {
          clearTimeout(button._closeTimeout);
          button._closeTimeout = null;
        }
        // Open the menu if entering button
        if (e.target.classList.contains("mega-menu-button")) {
          // Close all other buttons
          document
            .querySelectorAll(".mega-menu-button")
            .forEach(function (btn) {
              if (btn !== button) {
                btn.setAttribute("aria-expanded", "false");
                if (btn._closeTimeout) {
                  clearTimeout(btn._closeTimeout);
                  btn._closeTimeout = null;
                }
              }
            });
          button.setAttribute("aria-expanded", "true");
          setTimeout(updateBackdrop, 10);
        }
      }
    }
    function handleMenuLeave(e) {
      var parentMenuItem = e.target.closest(".mega-menu-item");
      if (parentMenuItem && !isMobile) {
        parentMenuItem._hovering = false;
        var button = parentMenuItem.querySelector(".mega-menu-button");
        if (button) {
          button._closeTimeout = setTimeout(function () {
            if (!parentMenuItem._hovering) {
              button.setAttribute("aria-expanded", "false");
              setTimeout(updateBackdrop, 10);
            }
          }, 200);
        }
      }
    }
    // Attach mouseenter/mouseleave to all current and future menu buttons and content
    function attachHoverListeners() {
      document
        .querySelectorAll(
          ".mega-menu-button:not(.mobile), .mega-menu-content > div",
        )
        .forEach(function (el) {
          el.removeEventListener("mouseenter", handleMenuEnter);
          el.removeEventListener("mouseleave", handleMenuLeave);
          el.addEventListener("mouseenter", handleMenuEnter);
          el.addEventListener("mouseleave", handleMenuLeave);
        });
    }
    // Initial attach
    attachHoverListeners();
    // If menus are dynamically added, you may want to call attachHoverListeners() again
    document.body.addEventListener("click", function (e) {
      // Set aria-expanded to true for mobile mega menu button on click (open only)
      if (
        e.target &&
        e.target.classList.contains("mega-menu-button") &&
        e.target.classList.contains("mobile")
      ) {
        e.target.setAttribute("aria-expanded", "true");
        setTimeout(updateBackdrop, 10);
        return;
      }
      // Always set aria-expanded to false for close buttons
      if (
        e.target &&
        (e.target.classList.contains("theme-mega-menu-close-button") ||
          e.target.classList.contains("menu-container__close-button"))
      ) {
        // Try to find the closest mega menu item (desktop)
        var menuItem = e.target.closest(".mega-menu-item");
        if (menuItem) {
          var button = menuItem.querySelector(".mega-menu-button");
          if (button) {
            button.setAttribute("aria-expanded", "false");
          }
        }
        // Try to find the closest mobile menu item (mobile)
        var mobileMenuItem = e.target.closest(".theme-mobile-menu-item");
        if (mobileMenuItem) {
          var mobileButton = mobileMenuItem.querySelector(
            ".mega-menu-button.mobile",
          );
          if (mobileButton) {
            mobileButton.setAttribute("aria-expanded", "false");
          }
        }
        setTimeout(updateBackdrop, 10);
      }
    });

    // Hide all menus if backdrop is hovered
    if (backdrop) {
      backdrop.addEventListener("mouseenter", function () {
        const openButtons = document.querySelectorAll(
          '.mega-menu-button[aria-expanded="true"]',
        );
        openButtons.forEach((btn) =>
          btn.setAttribute("aria-expanded", "false"),
        );
        setTimeout(updateBackdrop, 10);
      });
    }
  });
})();
