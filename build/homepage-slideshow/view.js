/******/ (() => { // webpackBootstrap
/*!****************************************!*\
  !*** ./src/homepage-slideshow/view.js ***!
  \****************************************/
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

(function () {
  const initHomepageSlideshowSwiper = () => {
    if (typeof window.Swiper === "undefined") {
      return false;
    }
    const slider = document.querySelector("#homepage-slideshow-wrapper");
    if (!slider || slider.swiper) {
      return true;
    }
    new window.Swiper(slider, {
      effect: "fade",
      fadeEffect: {
        crossFade: true
      },
      loop: true,
      autoplay: {
        delay: 4000
      },
      pagination: {
        el: slider.querySelector(".swiper-pagination"),
        clickable: true
      },
      speed: 800
    });
    return true;
  };
  const whenReady = callback => {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", callback, {
        once: true
      });
      return;
    }
    callback();
  };
  whenReady(() => {
    if (initHomepageSlideshowSwiper()) {
      return;
    }
    let attempts = 0;
    const maxAttempts = 50;
    const intervalId = window.setInterval(() => {
      attempts += 1;
      if (initHomepageSlideshowSwiper() || attempts >= maxAttempts) {
        window.clearInterval(intervalId);
      }
    }, 100);
  });
})();
/******/ })()
;
//# sourceMappingURL=view.js.map