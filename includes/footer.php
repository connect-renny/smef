<?php
// Shared site footer and scripts
?>
    <footer class="site-footer">
      <div class="site-footer__top">
        <div class="site-footer__inner">
          <!-- Apply badge, top corner of the red band (design) -->
          <a href="<?= t('contact.apply_url') ?>" target="_blank" rel="noopener" class="site-footer__apply">
            <img
              src="<?= asset('assets/images/apply-badge.png') ?>"
              alt="<?= t('footer.apply_alt') ?>"
              width="299"
              height="77"
            />
          </a>

          <h2 class="site-footer__title"><?= t('footer.title') ?></h2>

          <div class="site-footer__grid">
            <nav class="site-footer__links" aria-label="<?= t('footer.nav_label') ?>">
              <ul class="site-footer__column">
                <li><a href="<?= url('index.php') ?>"><?= t('footer.home') ?></a></li>
                <li><a href="<?= url('about.php') ?>"><?= t('footer.about') ?></a></li>
                <li><a href="<?= url('about.php#vision') ?>"><?= t('footer.vision') ?></a></li>
              </ul>
              <ul class="site-footer__column">
                <li><a href="<?= url('about.php#shareholders') ?>"><?= t('footer.shareholders') ?></a></li>
                <li><a href="<?= url('about.php#board') ?>"><?= t('footer.board') ?></a></li>
                <li><a href="<?= url('about.php#management') ?>"><?= t('footer.management') ?></a></li>
              </ul>
              <ul class="site-footer__column">
                <li><a href="<?= url('special-initiatives.php') ?>"><?= t('footer.initiatives') ?></a></li>
                <li><a href="<?= url('media.php') ?>"><?= t('footer.news') ?></a></li>
                <li><a href="<?= url('careers.php') ?>"><?= t('footer.careers') ?></a></li>
              </ul>
              <ul class="site-footer__column">
                <li><a href="<?= url('contact-us.php') ?>"><?= t('footer.contact') ?></a></li>
                <li><a href="<?= t('contact.apply_url') ?>" target="_blank" rel="noopener"><?= t('footer.application') ?></a></li>
              </ul>
            </nav>

            <div class="site-footer__contact">
              <a href="tel:+96822344000"
                ><i class="bi bi-telephone-fill"></i><span dir="ltr"><?= t('contact.phone') ?></span></a
              >
              <a href="mailto:info@smefoman.com"
                ><i class="bi bi-envelope-fill"></i><span dir="ltr"><?= t('contact.email') ?></span></a
              >
              <span><i class="bi bi-clock-fill"></i><span<?= enAttr(t('contact.hours')) ?>><?= t('contact.hours') ?></span></span>
            </div>

            <div class="site-footer__tools">
              <ul class="site-footer__social" aria-label="<?= t('social.links') ?>">
                <li>
                  <a href="https://www.facebook.com/smefoman" target="_blank" aria-label="<?= t('social.facebook') ?>"
                    ><i class="bi bi-facebook"></i
                  ></a>
                </li>
                <li>
                  <a href="#" aria-label="<?= t('social.twitter') ?>"><i class="bi bi-twitter-x"></i></a>
                </li>
                <li>
                  <a href="#" aria-label="<?= t('social.instagram') ?>"
                    ><i class="bi bi-instagram"></i
                  ></a>
                </li>
              </ul>
              <form class="site-footer__search" role="search">
                <label class="visually-hidden" for="footerSearch"><?= t('search.label') ?></label>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input id="footerSearch" type="search" placeholder="<?= t('search.placeholder') ?>" />
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="site-footer__bottom"<?= enAttr(t('footer.copyright')) ?>>
        <?= t('footer.copyright') ?>
      </div>
    </footer>
    <!-- /footer -->

    <!-- Return to top — ring fills with scroll progress -->
    <a
      href="javascript:;"
      id="return-top"
      class="return-top"
      aria-label="<?= t('common.back_to_top') ?>"
    >
      <svg
        class="return-top__progress"
        viewBox="-1 -1 102 102"
        aria-hidden="true"
      >
        <path
          class="return-top__progress-track"
          d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
        />
        <path
          class="return-top__progress-fill"
          d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
        />
      </svg>
      <img src="<?= asset('assets/images/up-icon.svg') ?>" alt="Up" />
    </a>

    <!-- Bootstrap core JavaScript -->
    <script src="<?= asset('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <!-- Swiper slider -->
    <script src="<?= asset('assets/js/swiper-bundle.min.js') ?>"></script>
    <!-- Smooth Scroll -->
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.39/dist/lenis.min.js"></script>
    <!-- Custom scroll -->
    <script src="<?= asset('assets/js/aos.js') ?>"></script>
    <!-- GSAP (preloader + scroll reveal) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <!-- Custom JS. ?v=<mtime> busts the browser cache on every edit, so script
         changes show up without a hard reload (same as style.css in head.php) -->
    <script src="<?= asset('assets/js/main.js') ?>?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?: time() ?>"></script>
    <script>
      // AOS animation. Swiper and AOS both read the document direction, so the
      // RTL pages mirror their slide and reveal directions automatically.
      AOS.init({
        duration: 900,
        easing: "ease-out-cubic",
        once: true,
      });
    </script>
  </body>
</html>
