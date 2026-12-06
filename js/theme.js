(function () {
  "use strict";
  // Add 'immediate-scroll' class to header on first scroll
  let immediateScrollAdded = false;
  window.addEventListener("scroll", function onFirstScroll() {
    if (!immediateScrollAdded) {
      var header = document.querySelector("header.wp-block-template-part");
      if (header) {
        header.classList.add("immediate-scroll");
      }
      immediateScrollAdded = true;
      window.removeEventListener("scroll", onFirstScroll);
    }
  });

  // Add/remove 'immediate-scroll' class to header on scroll (using GSAP ScrollTrigger if available)
  function setImmediateScrollClass(add) {
    var header = document.querySelector("header.wp-block-template-part");
    if (header) {
      if (add) {
        header.classList.add("immediate-scroll");
      } else {
        header.classList.remove("immediate-scroll");
      }
    }
  }

  if (typeof ScrollTrigger !== "undefined") {
    ScrollTrigger.create({
      trigger: "body",
      start: "top top",
      end: "bottom bottom",
      onUpdate: (self) => {
        if (self.scroll() > 0) {
          setImmediateScrollClass(true);
        } else {
          setImmediateScrollClass(false);
        }
      },
    });
  } else {
    window.addEventListener("scroll", function () {
      if (window.scrollY > 0) {
        setImmediateScrollClass(true);
      } else {
        setImmediateScrollClass(false);
      }
    });
  }

  // Toggle a class on header when scrolling past a certain point
  if (typeof ScrollTrigger !== "undefined") {
    ScrollTrigger.create({
      trigger: "header.wp-block-template-part",
      start: "top+=300 top",
      end: "top+=1000 top",
      scrub: true,
      markers: false,
      onEnter: () =>
        document
          .querySelector("header.wp-block-template-part")
          .classList.add("header-scrolled"),
      onLeaveBack: () =>
        document
          .querySelector("header.wp-block-template-part")
          .classList.remove("header-scrolled"),
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    // Refresh ScrollTrigger after fonts load
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(() => {
        if (typeof ScrollTrigger !== "undefined") {
          ScrollTrigger.refresh();
        }
      });
    }

    // Refresh ScrollTrigger on window resize
    window.addEventListener("resize", () => {
      if (typeof ScrollTrigger !== "undefined") {
        ScrollTrigger.refresh();
      }
    });

    // Scroll to top animation when #gototop is activated (works for dynamic/mobile markup too)
    function handleGoToTop(e) {
      const target = e.target;
      const goToTopButton =
        target && target.nodeType === 1 ? target.closest("#gototop") : null;
      if (!goToTopButton) {
        return;
      }

      e.preventDefault();
      e.stopPropagation();
      const scrollRoot = document.scrollingElement || document.documentElement;

      function forceScrollTop() {
        window.scrollTo(0, 0);
        document.documentElement.scrollTop = 0;
        document.body.scrollTop = 0;
        if (scrollRoot) {
          scrollRoot.scrollTop = 0;
        }
      }

      if (
        typeof gsap !== "undefined" &&
        typeof ScrollToPlugin !== "undefined"
      ) {
        gsap.registerPlugin(ScrollToPlugin);
        gsap.to(scrollRoot, {
          duration: 2.0,
          scrollTo: { y: 0, autoKill: false },
          ease: "power2.out",
          onComplete: forceScrollTop,
        });
      } else {
        if (scrollRoot && typeof scrollRoot.scrollTo === "function") {
          scrollRoot.scrollTo({ top: 0, behavior: "smooth" });
        }
        window.scrollTo({ top: 0, behavior: "smooth" });
        // Fallback for browsers with incomplete smooth-scroll support.
        setTimeout(() => {
          if (window.pageYOffset > 0) {
            forceScrollTop();
          }
        }, 350);
      }

      setTimeout(forceScrollTop, 900);
    }

    document.addEventListener("click", handleGoToTop);
    if (window.PointerEvent) {
      document.addEventListener("pointerup", handleGoToTop);
    } else {
      document.addEventListener("touchend", handleGoToTop, { passive: false });
    }

    // End default /////////////////////////////////////////////////////////////////////////////////////
  });

  // End DOMContentLoaded /////////////////////////////////////////////////////////////////////////////////////
})();
