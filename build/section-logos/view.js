/******/ (() => { // webpackBootstrap
/*!***********************************!*\
  !*** ./src/section-logos/view.js ***!
  \***********************************/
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
  const initSectionLogosSwipers = () => {
    if (typeof window.Swiper === "undefined") {
      return false;
    }
    const sliders = document.querySelectorAll(".section-logos-wrapper");
    sliders.forEach(slider => {
      if (slider.swiper) {
        return;
      }
      const slideCount = slider.querySelectorAll(".swiper-wrapper > .swiper-slide").length;
      const getVisibleSlides = maxSlides => {
        if (slideCount <= 1) {
          return 1;
        }
        return Math.min(maxSlides, slideCount - 1);
      };
      new window.Swiper(slider, {
        slidesPerView: getVisibleSlides(3),
        spaceBetween: 30,
        loop: true,
        speed: 5000,
        allowTouchMove: false,
        autoplay: {
          delay: 0,
          disableOnInteraction: false,
          pauseOnMouseEnter: false
        },
        pagination: {
          el: slider.querySelector(".swiper-pagination"),
          clickable: true
        },
        navigation: {
          nextEl: slider.querySelector(".swiper-button-next"),
          prevEl: slider.querySelector(".swiper-button-prev")
        },
        breakpoints: {
          1024: {
            slidesPerView: getVisibleSlides(6)
          }
        }
      });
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
    if (initSectionLogosSwipers()) {
      return;
    }
    let attempts = 0;
    const maxAttempts = 50;
    const intervalId = window.setInterval(() => {
      attempts += 1;
      if (initSectionLogosSwipers() || attempts >= maxAttempts) {
        window.clearInterval(intervalId);
      }
    }, 100);
  });
})();
/******/ })()
;
//# sourceMappingURL=view.js.map