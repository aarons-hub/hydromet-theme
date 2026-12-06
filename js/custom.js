(function ($) {
  "use strict";

  $(function () {
    // =========================
    // Accordion controls
    // =========================

    function enhanceAccordions() {
      const accordions = document.querySelectorAll(".wp-block-accordion");

      accordions.forEach((accordion) => {
        if (accordion.closest(".custom-accordion-wrapper")) return;

        const wrapper = document.createElement("div");
        wrapper.className = "custom-accordion-wrapper";

        accordion.parentNode.insertBefore(wrapper, accordion);

        wrapper.appendChild(accordion);

        const openBtn = document.createElement("button");
        openBtn.className =
          "open-accordion wp-block-button__link wp-element-button";
        openBtn.type = "button";
        openBtn.textContent = "Open All";

        const closeBtn = document.createElement("button");
        closeBtn.className =
          "close-accordion wp-block-button__link wp-element-button";
        closeBtn.type = "button";
        closeBtn.textContent = "Close All";

        wrapper.prepend(openBtn);
        wrapper.prepend(closeBtn);
      });
    }

    // Init
    enhanceAccordions();
    document.addEventListener("DOMContentLoaded", enhanceAccordions);

    // Accordion open/close all controls
    document.addEventListener("click", (e) => {
      if (!(e.target instanceof Element)) return;

      const wrapper = e.target.closest(".custom-accordion-wrapper");
      if (!wrapper) return;

      const toggles = wrapper.querySelectorAll(
        ".wp-block-accordion-heading__toggle",
      );

      // Open all
      if (e.target.matches(".open-accordion")) {
        toggles.forEach((btn) => {
          if (btn.getAttribute("aria-expanded") !== "true") {
            btn.click(); // 👈 trigger WP logic
          }
        });
      }

      // Close all
      if (e.target.matches(".close-accordion")) {
        toggles.forEach((btn) => {
          if (btn.getAttribute("aria-expanded") === "true") {
            btn.click(); // 👈 trigger WP logic
          }
        });
      }
    });

    // =========================
    // Enquire toggle
    // =========================

    $("#enquire-btn a.wp-block-button__link").on("click", function (e) {
      e.preventDefault();
      $("#product-form").toggleClass("active");
      $("#sticky-group").toggleClass("active");
    });

    // =========================
    // Swiper init
    // =========================

    const IS_DEV = false;

    if (typeof Swiper !== "undefined") {
      new Swiper(".swiper.front-page-logos", {
        slidesPerView: 2, // default (mobile)
        spaceBetween: 20,
        loop: true,
        speed: 3000,
        autoplay: IS_DEV
          ? false
          : {
              delay: 0,
              disableOnInteraction: false,
              pauseOnMouseEnter: true,
            },
        allowTouchMove: true,
        breakpoints: {
          768: { slidesPerView: 5 },
        },
      });
    }

    // =========================
    // JQuery Basic Table
    // =========================

    $(".wp-block-table table").basictable({
      breakpoint: 1170,
    });

    if (document.body.classList.contains("home")) {
      // =========================
      // Solutions animation (only on home page)
      // =========================
      const tl_solutions = gsap.timeline({
        scrollTrigger: {
          trigger: "#solutions",
          start: "top center",
          end: "bottom center",
          toggleActions: "play none none reverse",
          markers: false,
        },
      });
      tl_solutions
        .to(
          "#solutions .wp-block-heading",
          {
            opacity: 1,
            y: 0,
            duration: 1.0,
            ease: "power2.out",
          },
          "-=0.5", // overlap the image animation by 0.5s
        )
        .to(
          "#solutions .wp-block-column p",
          {
            opacity: 1,
            y: 0,
            duration: 1.0,
            ease: "power2.out",
          },
          "-=0.5", // overlap the image animation by 0.5s
        )
        .to(
          "#solutions .wp-block-buttons",
          {
            opacity: 1,
            y: 0,
            duration: 1.0,
            ease: "power2.out",
          },
          "-=0.5", // overlap the image animation by 0.5s
        );

      let mm = gsap.matchMedia();

      mm.add("(min-width: 800px)", () => {
        // =========================
        // Custom solutions animation
        // =========================

        const tl_custom_solutions = gsap.timeline({
          scrollTrigger: {
            trigger: "#custom-solutions",
            start: "top center+=100",
            end: "bottom center",
            toggleActions: "play none none reverse",
            markers: false,
          },
        });
        tl_custom_solutions
          .from("#custom-solutions img.wp-block-cover__image-background", {
            opacity: 0.3,
            scale: 1.5,
            duration: 0.5,
            ease: "power2.out",
          })
          .from(
            "#custom-solutions .wp-block-heading",
            {
              opacity: 0.3,
              x: -2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          )
          .from(
            "#custom-solutions .wp-block-buttons",
            {
              opacity: 0.3,
              x: -2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          );

        // =========================
        // Swift integration animation
        // =========================

        const t_swift_integration = gsap.timeline({
          scrollTrigger: {
            trigger: "#swift-integration",
            start: "top center+=100",
            end: "bottom center",
            toggleActions: "play none none reverse",
            markers: false,
          },
        });
        t_swift_integration
          .from("#swift-integration img.wp-block-cover__image-background", {
            opacity: 0.3,
            scale: 1.5,
            duration: 1.0,
            ease: "power2.out",
          })
          .from(
            "#swift-integration .wp-block-heading",
            {
              opacity: 0,
              x: 2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          )
          .from(
            "#swift-integration p",
            {
              opacity: 0,
              x: 2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          )
          .from(
            "#swift-integration .wp-block-buttons",
            {
              opacity: 0,
              x: -2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          );

        // =========================
        // Rigorous testing animation
        // =========================

        const tl_testing = gsap.timeline({
          scrollTrigger: {
            trigger: "#rigorous-testing",
            start: "top center+=100",
            end: "bottom center",
            toggleActions: "play none none reverse",
            markers: false,
          },
        });
        tl_testing
          .from("#rigorous-testing img.wp-block-cover__image-background", {
            opacity: 0.3,
            scale: 1.5,
            duration: 0.5,
            ease: "power2.out",
          })
          .from(
            "#rigorous-testing .wp-block-heading",
            {
              opacity: 0,
              x: -2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          )
          .from(
            "#rigorous-testing p",
            {
              opacity: 0,
              x: -2000,
              duration: 0.5,
              ease: "power2.out",
            },
            "-=0.5", // overlap the image animation by 0.5s
          );

        // =========================
        // Wiggle animation
        // =========================

        const tl_wiggle = gsap.timeline({ repeat: 3, repeatDelay: 4 });
        tl_wiggle
          .to("#cta .wp-block-button", {
            scale: 1.05,
            duration: 0.1,
            ease: "power1.inOut",
            yoyo: true,
            repeat: 5,
          })
          .set("#cta .wp-block-button", { rotation: 0 });
      });
    }

    // =========================
    // Ninja Forms hook
    // =========================

    $(document).on("nfFormReady", function () {
      var $h1 = $(
        ".page-template-page-with-left-nav main h1.wp-block-post-title",
      );
      var $form = $("#product-form");
      var $input = $form.find("input.ninja-forms-field").first();

      if ($h1.length && $input.length) {
        var h1Text = $h1.text().trim();

        if (!$input.val()) {
          $input.val(h1Text).trigger("change");
        }
      }
    });
  });
})(jQuery);
