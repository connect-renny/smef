// Smooth Scroll

const lenis = new Lenis();
function raf(time) {
  lenis.raf(time);
  requestAnimationFrame(raf);
}
requestAnimationFrame(raf);

// GSAP ScrollTrigger — register and keep it in sync with Lenis
if (window.gsap && window.ScrollTrigger) {
  gsap.registerPlugin(ScrollTrigger);
  lenis.on("scroll", ScrollTrigger.update);
}

// Lock scrolling immediately while the preloader is present.
// Lenis scrolls programmatically, so native overflow:hidden isn't enough —
// stop the Lenis instance too and pin the page to the top.
if (document.querySelector(".loader-overlay")) {
  document.body.style.overflow = "hidden";
  lenis.stop();
  lenis.scrollTo(0, { immediate: true });
}

function unlockScroll() {
  document.body.style.overflow = "";
  lenis.start();
  // Let deferred hero animations know the preloader is gone
  document.dispatchEvent(new CustomEvent("preloader:done"));
}

// Preloader — spinning ring + gold progress bar over the corniche backdrop.
(function () {
  var loaderOverlay = document.querySelector(".loader-overlay");
  if (!loaderOverlay) return;

  var loaderFill = loaderOverlay.querySelector(".loader-line__fill");
  var progress = 0;
  var dismissed = false;
  var pageLoaded = false;

  // Creep the bar forward on a timer so it always feels alive, easing off as it
  // nears the top. The real load event snaps it home.
  var creep = setInterval(function () {
    if (progress < 90) {
      progress += (90 - progress) * 0.08 + 0.6;
      setFill(progress);
    }
  }, 90);

  function setFill(value) {
    if (loaderFill) loaderFill.style.width = Math.min(value, 100) + "%";
  }

  function dismiss() {
    if (dismissed) return;
    dismissed = true;
    clearInterval(creep);
    setFill(100);

    loaderOverlay.classList.add("is-hidden");
    unlockScroll();

    var done = function () {
      loaderOverlay.style.display = "none";
    };
    loaderOverlay.addEventListener("transitionend", done, { once: true });
    // Safety net in case transitionend never fires.
    setTimeout(done, 800);
  }

  function finish() {
    if (!pageLoaded) return;
    // Let the bar reach 100% before the overlay fades.
    setTimeout(dismiss, 350);
  }

  window.addEventListener("load", function () {
    pageLoaded = true;
    finish();
  });

  // If the page is already loaded (cached), fire immediately.
  if (document.readyState === "complete") {
    pageLoaded = true;
    finish();
  }

  // Fallback — never trap the user if the load event is missed.
  setTimeout(function () {
    pageLoaded = true;
    dismiss();
  }, 8000);
})();

// Reading direction. clip-path and transform have no logical equivalent, so
// the animations below mirror themselves from this rather than from CSS.
var IS_RTL = document.documentElement.dir === "rtl";

// A wipe that uncovers along the reading direction: it clips the trailing edge
// in LTR and the leading edge in RTL, so the image always grows the way the
// eye travels.
function wipeFrom(amount) {
  return IS_RTL ? "inset(0 0 0 " + amount + ")" : "inset(0 " + amount + " 0 0)";
}

// reveal__pic — image wipe + zoom on scroll into view
if (window.gsap && window.ScrollTrigger) {
  gsap.utils.toArray(".reveal__pic").forEach(function (pic) {
    var img = pic.querySelector("img");

    var tl = gsap.timeline({
      scrollTrigger: {
        trigger: pic,
        start: "top 75%",
      },
    });

    tl.fromTo(
      pic,
      { clipPath: wipeFrom("100%") },
      { clipPath: wipeFrom("0%"), duration: 1.2, ease: "power3.out" },
    ).fromTo(
      img,
      { scale: 1.15, y: 40 },
      { scale: 1, y: 0, duration: 1.4, ease: "power3.out" },
      "<",
    );
  });
}

// Navbar fixed on scroll
window.addEventListener("scroll", function () {
  var sticky = document.querySelector(".navbar-main");
  if (!sticky) return;
  var scroll = window.pageYOffset || document.documentElement.scrollTop;

  if (scroll >= 10) {
    sticky.classList.add("navbar-fixed");
  } else {
    sticky.classList.remove("navbar-fixed");
  }
});

// ─── Mobile drawer ────────────────────────────────────────────────────────────
(function () {
  var hamburger = document.getElementById("btnHamburger");
  var drawer = document.getElementById("mobileDrawer");
  var backdrop = document.getElementById("mobileBackdrop");
  var closeBtn = document.getElementById("btnDrawerClose");

  if (!hamburger || !drawer || !backdrop) return;

  // Translated labels ride on the button as data attributes; fall back to
  // English only if the markup is ever missing them.
  var labelOpen = hamburger.getAttribute("data-label-open") || "Open menu";
  var labelClose = hamburger.getAttribute("data-label-close") || "Close menu";

  function openDrawer() {
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
    backdrop.classList.add("is-visible");
    hamburger.classList.add("is-active");
    hamburger.setAttribute("aria-expanded", "true");
    hamburger.setAttribute("aria-label", labelClose);
    document.body.style.overflow = "hidden";
  }

  function closeDrawer() {
    drawer.classList.remove("is-open");
    drawer.setAttribute("aria-hidden", "true");
    backdrop.classList.remove("is-visible");
    hamburger.classList.remove("is-active");
    hamburger.setAttribute("aria-expanded", "false");
    hamburger.setAttribute("aria-label", labelOpen);
    document.body.style.overflow = "";
  }

  hamburger.addEventListener("click", function () {
    drawer.classList.contains("is-open") ? closeDrawer() : openDrawer();
  });

  if (closeBtn) closeBtn.addEventListener("click", closeDrawer);
  backdrop.addEventListener("click", closeDrawer);

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && drawer.classList.contains("is-open"))
      closeDrawer();
  });

  drawer.querySelectorAll(".mobile-drawer__link").forEach(function (link) {
    link.addEventListener("click", closeDrawer);
  });

  // About-Us submenu accordion (expand/collapse on caret tap)
  drawer.querySelectorAll(".mobile-drawer__toggle").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var item = btn.closest(".mobile-drawer__item--dropdown");
      if (!item) return;
      var expanded = item.classList.toggle("is-expanded");
      btn.setAttribute("aria-expanded", expanded ? "true" : "false");
    });
  });

  // Submenu links close the drawer on navigation
  drawer.querySelectorAll(".mobile-drawer__sublink").forEach(function (link) {
    link.addEventListener("click", closeDrawer);
  });
})();

// Scroll to top----------------

// Get the return-top button element
var returnTopButton = document.getElementById("return-top");

if (returnTopButton) {
  // Prime the progress ring: hide the full stroke, then reveal it as the
  // page scrolls by animating stroke-dashoffset back toward 0.
  var progressPath = returnTopButton.querySelector(
    ".return-top__progress-fill",
  );
  var pathLength = progressPath ? progressPath.getTotalLength() : 0;

  if (progressPath) {
    progressPath.style.transition = "none";
    progressPath.style.strokeDasharray = pathLength + " " + pathLength;
    progressPath.style.strokeDashoffset = pathLength;
    progressPath.getBoundingClientRect(); // force a reflow so the reset sticks
    progressPath.style.transition = "stroke-dashoffset 10ms linear";
  }

  // Toggle visibility + update the ring from scroll position
  var handleReturnTop = function (scroll, limit) {
    if (scroll >= 50) {
      returnTopButton.classList.add("is-visible");
    } else {
      returnTopButton.classList.remove("is-visible");
    }

    if (progressPath && limit > 0) {
      var offset = pathLength - (scroll / limit) * pathLength;
      progressPath.style.strokeDashoffset = Math.max(0, offset);
    }
  };

  var nativeLimit = function () {
    return document.documentElement.scrollHeight - window.innerHeight;
  };

  // Drive from Lenis when available (it reports scroll + limit), else native
  if (typeof lenis !== "undefined" && lenis) {
    lenis.on("scroll", function (e) {
      handleReturnTop(e.scroll || window.scrollY, e.limit || nativeLimit());
    });
  } else {
    window.addEventListener("scroll", function () {
      handleReturnTop(window.scrollY, nativeLimit());
    });
  }

  // Smooth-scroll to top on click (prefer Lenis so it plays nicely)
  returnTopButton.addEventListener("click", function () {
    if (typeof lenis !== "undefined" && lenis) {
      lenis.scrollTo(0);
    } else {
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  });
}

// Non-funded facility types slider (products page)
if (document.querySelector(".guarantees-swiper")) {
  new Swiper(".guarantees-swiper", {
    slidesPerView: 1.15,
    spaceBetween: 20,
    grabCursor: true,
    speed: 700,
    breakpoints: {
      576: { slidesPerView: 2, spaceBetween: 24 },
      992: { slidesPerView: 3, spaceBetween: 32 },
      1300: { slidesPerView: 4, spaceBetween: 40 },
    },
  });
}

// ─── Success story background parallax ──────────────────────────────────────
// The photo drifts slower than the page scroll for a light sense of depth.
// Transform-only and scrubbed by ScrollTrigger (kept in sync with Lenis), so
// it stays cheap; the image is oversized in CSS so no edge is ever exposed.
(function () {
  var bg = document.querySelector(".success__bg");
  if (!bg || !window.gsap || !window.ScrollTrigger) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  gsap.fromTo(
    bg,
    { y: -60 },
    {
      y: 60,
      ease: "none",
      scrollTrigger: {
        trigger: ".success",
        start: "top bottom", // section enters the viewport
        end: "bottom top", // section leaves the viewport
        scrub: true,
      },
    },
  );
})();

// ─── Hero title flip-fade ────────────────────────────────────────────────────
// Splits the hero heading into words and flips (rotateX) + fades each into view,
// once, after the preloader has finished. Transform/opacity only, so it never
// nudges the layout.
(function () {
  var title = document.querySelector(".hero__title");
  if (!title) return;

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  var played = false;
  var willAnimate = !!window.gsap && !reduceMotion.matches;

  // Hide the heading up front so it never flashes in before the flip starts.
  // Only when we can actually animate — otherwise it stays plain static text.
  // Runs while the preloader still covers the page, so the hide is unseen.
  if (willAnimate) title.style.visibility = "hidden";

  // Wrap each word in an inline-block span; keep real spaces and any <br>
  // line breaks so it wraps exactly like the original heading.
  function splitWords(el) {
    var nodes = Array.prototype.slice.call(el.childNodes);
    el.textContent = "";
    var spans = [];
    nodes.forEach(function (node) {
      if (node.nodeName === "BR") {
        el.appendChild(node);
        return;
      }
      if (node.nodeType !== 3) return;
      var words = node.textContent.trim().split(/\s+/).filter(Boolean);
      words.forEach(function (word) {
        if (spans.length && el.lastChild && el.lastChild.nodeName !== "BR") {
          el.appendChild(document.createTextNode(" "));
        }
        var span = document.createElement("span");
        span.className = "flip-word";
        span.textContent = word;
        el.appendChild(span);
        spans.push(span);
      });
    });
    return spans;
  }

  function run() {
    if (played) return;
    played = true;

    // No GSAP or reduced motion — leave the heading as plain static text
    if (!willAnimate) return;

    var words = splitWords(title);
    // Establish the hidden "from" state before revealing the title, so the
    // first painted frame is already flipped away (no full-opacity flash).
    gsap.set(words, {
      transformOrigin: "50% 100%",
      rotationX: -90,
      opacity: 0,
    });
    title.style.visibility = "visible";
    gsap.to(words, {
      rotationX: 0,
      opacity: 1,
      duration: 0.85,
      ease: "power3.out",
      stagger: 0.09,
    });
  }

  // Wait for the preloader; if there is none, run right away
  if (document.querySelector(".loader-overlay")) {
    document.addEventListener("preloader:done", run, { once: true });
  } else {
    run();
  }
})();

// ─── Testimonials — profile thumbs synced to the big quote slide ──────────────
// No-ops on pages without .testi-thumbs / .testi-main or without Swiper.
(function () {
  if (typeof Swiper === "undefined") return;
  var thumbsEl = document.querySelector(".testi-thumbs");
  var mainEl = document.querySelector(".testi-main");
  if (!thumbsEl || !mainEl) return;

  var thumbs = new Swiper(thumbsEl, {
    slidesPerView: 2,
    spaceBetween: 8,
    watchSlidesProgress: true,
    breakpoints: {
      480: { slidesPerView: 3 },
      768: { slidesPerView: 4 },
      992: { slidesPerView: 6 },
    },
  });

  new Swiper(mainEl, {
    slidesPerView: 1,
    spaceBetween: 0,
    speed: 2000, // slower, smoother slide
    thumbs: { swiper: thumbs },
  });
})();

// ─── Product modal ───────────────────────────────────────────────────────────
// "Learn More" on any product row / guarantee card opens a modal populated from
// that product’s image, title and category. A hidden .product-modal-full block
// inside the article supplies the long copy; otherwise the short blurb is used.
// data-modal-img / -accent / -title on the article override the defaults.
(function () {
  var modal = document.getElementById("productModal");
  if (!modal) return;

  var dialog = modal.querySelector(".product-modal__dialog");
  var imgEl = modal.querySelector(".product-modal__img");
  var crumbEl = modal.querySelector(".product-modal__breadcrumb");
  var brandEl = modal.querySelector(".product-modal__brand");
  var titleEl = modal.querySelector(".product-modal__title");
  var bodyEl = modal.querySelector(".product-modal__body");
  var scrollEl = modal.querySelector(".product-modal__scroll");
  var lastTrigger = null;
  // The breadcrumb's first crumb is translated copy, so it comes from the
  // markup rather than being hard-coded here.
  var crumbRoot = modal.getAttribute("data-modal-crumb-root") || "Products";

  var ACCENTS = ["red", "green", "gray", "white"];

  // ── Photo loading ─────────────────────────────────────────────────────────
  // The modal reuses one <img>. Swapping its src leaves the previous product's
  // photo on screen until the new file arrives, so the photo is hidden the
  // moment the src changes and shown again only when that exact file has
  // loaded and decoded. `photoToken` drops a late load from a product the
  // visitor has already moved past.
  var photoToken = 0;
  var preloaded = {};

  function preload(src) {
    if (!src || preloaded[src]) return;
    preloaded[src] = true;
    var img = new Image();
    img.decoding = "async";
    img.src = src;
  }

  function showPhoto(src, alt) {
    var token = ++photoToken;
    imgEl.alt = alt;
    if (!src) return;
    if (imgEl.getAttribute("src") === src && imgEl.complete) {
      imgEl.classList.remove("is-loading");
      return;
    }

    imgEl.classList.add("is-loading");
    imgEl.src = src;

    function reveal() {
      if (token === photoToken) imgEl.classList.remove("is-loading");
    }
    if (imgEl.decode) {
      imgEl.decode().then(reveal, reveal); // reject = broken file; don't hide forever
    } else if (imgEl.complete) {
      reveal();
    } else {
      imgEl.addEventListener("load", reveal, { once: true });
      imgEl.addEventListener("error", reveal, { once: true });
    }
  }

  // Warm the cache: a product's photo as soon as the visitor points at or
  // focuses its "Learn More", and every photo once the page is idle.
  function triggerSrc(el) {
    var article = el.closest("article[data-modal-img]");
    return article ? article.getAttribute("data-modal-img") : "";
  }
  ["pointerover", "focusin", "touchstart"].forEach(function (type) {
    document.addEventListener(
      type,
      function (e) {
        var btn = e.target.closest &&
          e.target.closest(".products-stage__btn, .guarantee-card__btn");
        if (btn) preload(triggerSrc(btn));
      },
      { passive: true }
    );
  });
  function preloadAll() {
    document.querySelectorAll("article[data-modal-img]").forEach(function (a) {
      preload(a.getAttribute("data-modal-img"));
    });
  }
  window.addEventListener("load", function () {
    if ("requestIdleCallback" in window) {
      requestIdleCallback(preloadAll, { timeout: 4000 });
    } else {
      setTimeout(preloadAll, 2000);
    }
  });

  function openModal(btn) {
    var article = btn.closest("article");
    if (!article) return;

    var title = article.querySelector(
      ".products-stage__title, .guarantee-card__title"
    );
    var full = article.querySelector(".product-modal-full");
    var text = article.querySelector(
      ".products-stage__text, .guarantee-card__text"
    );

    // Category → breadcrumb "Products | <Category> |"
    var category = "";
    var catSection = btn.closest(".products-category");
    if (catSection) {
      var catTitle = catSection.querySelector(".products-category__title");
      category = catTitle ? catTitle.textContent.trim() : "";
    } else {
      var tagged = btn.closest("[data-modal-category]");
      if (tagged) category = tagged.getAttribute("data-modal-category");
    }

    // Per-product artwork; the INMA logo is baked into each modal image
    showPhoto(
      article.getAttribute("data-modal-img"),
      title ? title.textContent.trim() : ""
    );

    // Colour panel — red / green / gray, per the approved design
    var accent = article.getAttribute("data-modal-accent") || "red";
    ACCENTS.forEach(function (name) {
      dialog.classList.toggle(
        "product-modal__dialog--" + name,
        name === accent
      );
    });

    crumbEl.innerHTML =
      crumbRoot +
      " &nbsp;<span>|</span>&nbsp; " +
      (category ? category + " &nbsp;<span>|</span>" : "");

    // Brand mark (Masar, Mazaya) — only products that have one show it
    if (brandEl) {
      var logo = article.getAttribute("data-modal-logo");
      brandEl.hidden = !logo;
      brandEl.src = logo || "";
      brandEl.alt = logo && title ? title.textContent.trim() : "";
    }

    // The panel is narrow, so titles carry their own line breaks
    var titleOverride = article.getAttribute("data-modal-title");
    titleEl.innerHTML = titleOverride || (title ? title.innerHTML : "");

    bodyEl.innerHTML = full
      ? full.innerHTML
      : text
      ? "<p>" + text.innerHTML + "</p>"
      : "";
    lastTrigger = btn;
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("product-modal-open");

    // Always open at the top — the dialog otherwise keeps the scroll position
    // left behind by the last product. .__scroll is the inner scroller; the
    // overlay only scrolls as a fallback on short viewports, so reset both.
    if (scrollEl) scrollEl.scrollTop = 0;
    modal.scrollTop = 0;
    if (typeof lenis !== "undefined" && lenis.stop) lenis.stop();
  }

  function closeModal() {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.classList.remove("product-modal-open");
    if (typeof lenis !== "undefined" && lenis.start) lenis.start();
    if (lastTrigger) {
      lastTrigger.focus();
      lastTrigger = null;
    }
  }

  // Delegate clicks on every "Learn More" trigger
  document.addEventListener("click", function (e) {
    var btn = e.target.closest(".products-stage__btn, .guarantee-card__btn");
    if (btn) {
      e.preventDefault();
      openModal(btn);
      return;
    }
    if (e.target.closest("[data-modal-close]")) {
      e.preventDefault();
      closeModal();
    }
  });

  // Close on Escape
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && modal.classList.contains("is-open")) closeModal();
  });
})();

// ─── Page transition ─────────────────────────────────────────────────────────
// Fades <main> out before following an internal link, so the next page's
// fade-in (or the home preloader) picks up where this leaves off. The entrance
// half is pure CSS — see _page-transition.scss — so this only handles the exit.
(function () {
  var EXIT_MS = 200; // must match .is-leaving's transition duration

  var reduceMotion = window.matchMedia
    ? window.matchMedia("(prefers-reduced-motion: reduce)").matches
    : false;
  if (reduceMotion) return;

  // Decide whether a click should be treated as "leaving this page".
  function isInternalNavigation(e, link) {
    // Let the browser handle new-tab / download / modified clicks itself.
    if (e.defaultPrevented) return false;
    if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
      return false;
    }
    if (link.hasAttribute("download")) return false;
    if (link.target && link.target !== "_self") return false;
    if (link.hasAttribute("data-no-transition")) return false;

    // Placeholder and in-page links navigate nowhere.
    var href = link.getAttribute("href");
    if (!href || href.charAt(0) === "#") return false;

    // tel:, mailto:, javascript: — not page loads.
    if (link.protocol !== "https:" && link.protocol !== "http:") return false;
    if (link.origin !== window.location.origin) return false;

    // A hash link into the page we are already on just scrolls.
    if (link.pathname === window.location.pathname && link.hash) return false;

    return true;
  }

  document.addEventListener("click", function (e) {
    var link = e.target.closest("a[href]");
    if (!link || !isInternalNavigation(e, link)) return;

    e.preventDefault();
    document.documentElement.classList.add("is-leaving");

    setTimeout(function () {
      window.location.href = link.href;
    }, EXIT_MS);
  });

  // Coming back via the browser's back button can restore the page from the
  // bfcache mid-fade; clear the class so it is not left blank.
  window.addEventListener("pageshow", function (e) {
    if (e.persisted) document.documentElement.classList.remove("is-leaving");
  });
})();
