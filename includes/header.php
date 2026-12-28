<?php
// Shared site header
?>
<?php if (isset($activePage) && $activePage === 'home'): ?>
    <!-- ═══════════════════════════ PRELOADER ══════════════════════════════════ -->
    <div class="loader-overlay" aria-label="<?= t('loader.aria') ?>" role="status" aria-live="polite">
      <div class="loader">
        <div class="loader__ring">
          <div class="loader__logo-icon">
            <img src="<?= asset('assets/images/loader.svg') ?>" alt="Inma" />
          </div>
        </div>
        <div class="loader__label"><?= t('loader.loading') ?><span class="loader__dots"><span>.</span><span>.</span><span>.</span></span></div>
        <div class="loader-line">
          <div class="loader-line__fill"></div>
        </div>
      </div>
    </div>
<?php endif; ?>
    <!-- ═══════════════════════════ HEADER ═══════════════════════════════════ -->
    <header class="header" id="header">
      <div class="container">
        <div class="header__inner">
          <!-- Logo -->
          <a href="<?= url('index.php') ?>" class="header__logo" aria-label="<?= t('site.home_label') ?>">
            <img src="<?= asset('assets/images/smef-logo.svg') ?>" alt="<?= t('site.logo_alt') ?>" />
          </a>

          <!-- Right column: top contact bar + main nav bar -->
          <div class="header__main">
            <!-- Top contact bar -->
            <div class="header__topbar">
              <a href="tel:+96822344000" class="contact-item">
                <span class="contact-item__icon">
                  <img src="<?= asset('assets/images/tele-icon.svg') ?>" alt="" />
                </span>
                <span class="contact-item__text" dir="ltr"><?= t('contact.phone') ?></span>
              </a>
              <a href="mailto:info@smefoman.com" class="contact-item">
                <span class="contact-item__icon">
                  <img src="<?= asset('assets/images/mail-icon.svg') ?>" alt="" />
                </span>
                <span class="contact-item__text" dir="ltr"><?= t('contact.email') ?></span>
              </a>
              <span class="contact-item">
                <span class="contact-item__icon">
                  <img src="<?= asset('assets/images/time-icon.svg') ?>" alt="" />
                </span>
                <span class="contact-item__text"><?= t('contact.hours') ?></span>
              </span>

              <!-- Language switch — same page, other language -->
              <?php /* Arabic switch hidden for now
              <a
                href="<?= alternateUrl($lang === 'ar' ? 'en' : 'ar') ?>"
                class="contact-item contact-item--lang"
                title="<?= t('lang.switch_title') ?>"
                lang="<?= $lang === 'ar' ? 'en' : 'ar' ?>"
              >
                <span class="contact-item__icon">
                  <i class="bi bi-globe2"></i>
                </span>
                <span class="contact-item__text"><?= t('lang.switch_label') ?></span>
              </a>
              */ ?>

              <div class="header__utils">
                <!-- Social -->
                <ul class="header__social">
                  <li>
                    <a href="https://www.facebook.com/smefoman" target="_blank" aria-label="<?= t('social.facebook') ?>"
                      ><i class="bi bi-facebook"></i
                    ></a>
                  </li>
                  <li>
                    <a href="#" aria-label="<?= t('social.twitter') ?>"
                      ><i class="bi bi-twitter-x"></i
                    ></a>
                  </li>
                  <li>
                    <a href="#" aria-label="<?= t('social.instagram') ?>"
                      ><i class="bi bi-instagram"></i
                    ></a>
                  </li>
                </ul>

                <!-- Search -->
                <form class="header__search" role="search" action="#">
                  <button
                    type="submit"
                    class="header__search-btn"
                    aria-label="<?= t('search.label') ?>"
                  >
                    <i class="bi bi-search"></i>
                  </button>
                  <input
                    type="search"
                    class="header__search-input"
                    placeholder="<?= t('search.placeholder') ?>"
                    aria-label="<?= t('search.label') ?>"
                  />
                </form>
              </div>
            </div>

            <!-- Main nav bar -->
            <div class="header__bar">
              <nav class="nav-main" aria-label="<?= t('nav.label') ?>">
                <ul class="nav-main__list">
                  <li class="nav-main__item<?= ($activePage === 'home') ? ' active' : '' ?>">
                    <a href="<?= url('index.php') ?>" class="nav-main__link"><?= t('nav.home') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'about') ? ' active' : '' ?>">
                    <a href="<?= url('about.php') ?>" class="nav-main__link"><?= t('nav.about') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'products' || $activePage === 'product-detail') ? ' active' : '' ?>">
                    <a href="<?= url('products.php') ?>" class="nav-main__link"><?= t('nav.products') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'initiatives') ? ' active' : '' ?>">
                    <a href="<?= url('special-initiatives.php') ?>" class="nav-main__link"><?= t('nav.services') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'testimonials') ? ' active' : '' ?>">
                    <a href="<?= url('testimonials.php') ?>" class="nav-main__link"><?= t('nav.testimonials') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'media') ? ' active' : '' ?>">
                    <a href="<?= url('media.php') ?>" class="nav-main__link"><?= t('nav.media') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'careers') ? ' active' : '' ?>">
                    <a href="<?= url('careers.php') ?>" class="nav-main__link"><?= t('nav.careers') ?></a>
                  </li>
                  <li class="nav-main__item<?= ($activePage === 'contact') ? ' active' : '' ?>">
                    <a href="<?= url('contact-us.php') ?>" class="nav-main__link"><?= t('nav.contact') ?></a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>

          <!-- Hamburger (mobile) -->
          <!-- The open/close labels travel with the markup so the script can
               swap them without hard-coding English. -->
          <button
            class="btn-hamburger"
            id="btnHamburger"
            aria-label="<?= t('nav.open_menu') ?>"
            aria-expanded="false"
            data-label-open="<?= t('nav.open_menu') ?>"
            data-label-close="<?= t('nav.close_menu') ?>"
          >
            <span class="btn-hamburger__bar"></span>
            <span class="btn-hamburger__bar"></span>
            <span class="btn-hamburger__bar"></span>
          </button>
        </div>
      </div>
    </header>
    <!-- /header -->

    <!-- Mobile backdrop -->
    <div class="mobile-backdrop" id="mobileBackdrop"></div>

    <!-- Mobile drawer -->
    <nav
      class="mobile-drawer"
      id="mobileDrawer"
      aria-label="<?= t('nav.mobile_label') ?>"
      aria-hidden="true"
    >
      <div class="mobile-drawer__head">
        <a
          href="<?= url('index.php') ?>"
          class="mobile-drawer__logo"
          aria-label="<?= t('site.home_label') ?>"
        >
          <img src="<?= asset('assets/images/smef-logo.svg') ?>" alt="<?= t('site.logo_alt') ?>" />
        </a>
        <button
          class="mobile-drawer__close"
          id="btnDrawerClose"
          aria-label="<?= t('nav.close_menu') ?>"
        >
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <!-- Language switch — kept at the top of the drawer and styled as a
           button, so it reads as a control rather than another contact line
           and is reachable without scrolling the menu. -->
      <?php /* Arabic switch hidden for now
      <a
        href="<?= alternateUrl($lang === 'ar' ? 'en' : 'ar') ?>"
        class="mobile-drawer__lang"
        lang="<?= $lang === 'ar' ? 'en' : 'ar' ?>"
        title="<?= t('lang.switch_title') ?>"
      >
        <i class="bi bi-globe2" aria-hidden="true"></i>
        <span><?= t('lang.switch_label') ?></span>
      </a>
      */ ?>

      <ul class="mobile-drawer__list">
        <li class="mobile-drawer__item<?= ($activePage === 'home') ? ' active' : '' ?>">
          <a href="<?= url('index.php') ?>" class="mobile-drawer__link"><?= t('nav.home') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'about') ? ' active' : '' ?>">
          <a href="<?= url('about.php') ?>" class="mobile-drawer__link"><?= t('nav.about') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'products' || $activePage === 'product-detail') ? ' active' : '' ?>">
          <a href="<?= url('products.php') ?>" class="mobile-drawer__link"><?= t('nav.products') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'initiatives') ? ' active' : '' ?>">
          <a href="<?= url('special-initiatives.php') ?>" class="mobile-drawer__link"><?= t('nav.services') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'testimonials') ? ' active' : '' ?>">
          <a href="<?= url('testimonials.php') ?>" class="mobile-drawer__link"><?= t('nav.testimonials') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'media') ? ' active' : '' ?>">
          <a href="<?= url('media.php') ?>" class="mobile-drawer__link"><?= t('nav.media') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'careers') ? ' active' : '' ?>">
          <a href="<?= url('careers.php') ?>" class="mobile-drawer__link"><?= t('nav.careers') ?></a>
        </li>
        <li class="mobile-drawer__item<?= ($activePage === 'contact') ? ' active' : '' ?>">
          <a href="<?= url('contact-us.php') ?>" class="mobile-drawer__link"><?= t('nav.contact') ?></a>
        </li>
      </ul>

      <div class="mobile-drawer__foot">
        <div class="mobile-drawer__contact">
          <a href="tel:+96822344000" class="contact-item">
            <span class="contact-item__icon">
              <img src="<?= asset('assets/images/tele-icon.svg') ?>" alt="" />
            </span>
            <span class="contact-item__text" dir="ltr"><?= t('contact.phone') ?></span>
          </a>
          <a href="mailto:info@smefoman.com" class="contact-item">
            <span class="contact-item__icon">
              <img src="<?= asset('assets/images/mail-icon.svg') ?>" alt="" />
            </span>
            <span class="contact-item__text" dir="ltr"><?= t('contact.email') ?></span>
          </a>
          <span class="contact-item">
            <span class="contact-item__icon">
              <img src="<?= asset('assets/images/time-icon.svg') ?>" alt="" />
            </span>
            <span class="contact-item__text"><?= t('contact.hours') ?></span>
          </span>
        </div>
        <ul class="header__social">
          <li>
            <a href="https://www.facebook.com/smefoman" target="_blank" aria-label="<?= t('social.facebook') ?>"><i class="bi bi-facebook"></i></a>
          </li>
          <li>
            <a href="#" aria-label="<?= t('social.twitter') ?>"
              ><i class="bi bi-twitter-x"></i
            ></a>
          </li>
          <li>
            <a href="#" aria-label="<?= t('social.instagram') ?>"
              ><i class="bi bi-instagram"></i
            ></a>
          </li>
        </ul>
      </div>
    </nav>
    <!-- /mobile drawer -->
