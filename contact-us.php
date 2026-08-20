<?php
require_once __DIR__ . '/includes/lang.php';
$c = content('contact');
$pageTitle = $c['page_title'];
$activePage = 'contact';
include __DIR__ . "/includes/head.php";
include __DIR__ . "/includes/header.php";
?>
    <main>
      <!-- ═══════════════════════════ CONTACT HERO ═════════════════════════════ -->
      <section class="contact-hero">
        <div class="container">
          <h1 class="contact-hero__title" data-aos="fade-up">
            <?= $c['hero_title'] ?>
          </h1>
          <p
            class="contact-hero__intro"
            data-aos="fade-up"
            data-aos-delay="150"
          >
            <?= $c['hero_intro'] ?>
          </p>

          <div
            class="contact-hero__grid"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <!-- Logo -->
            <div class="contact-hero__brand">
              <img src="<?= asset('assets/images/smef-logo-contact.png') ?>" alt="<?= t('site.logo_alt') ?>" />
            </div>

            <!-- Head Office. Address lines come from lang/<lang>.php, shared
                 with the contact block on the home/about/services pages. -->
            <address class="contact-hero__col">
              <strong><?= t('address.head_office') ?></strong><br />
              <?= t('address.org') ?><br />
              <?= t('address.pobox') ?>, <?= t('address.country') ?><br />
              <?= t('address.floor') ?>, <?= t('address.mall') ?><br />
              <?= t('address.district') ?><br />
              <br />
              <?= t('address.tel_label') ?>: <span dir="ltr"><?= t('contact.phone') ?></span><br />
              <?= t('address.email_label') ?>: <span dir="ltr"><?= t('contact.email') ?></span>
            </address>

            <!-- Branches -->
            <div class="contact-hero__col">
              <?php foreach (tv('address.branches') as $branch): ?>
              <address class="contact-hero__branch">
                <strong><?= $branch['name'] ?></strong><br />
                <?= $branch['person'] ?><br />
                <?= $branch['numbers'] ?>
              </address>
              <?php endforeach; ?>
            </div>

            <!-- WhatsApp -->
            <div class="contact-hero__whatsapp">
              <a href="#">
                <img
                  src="<?= asset('assets/images/whatsapp-icon.png') ?>"
                  alt="WhatsApp"
                  class="contact-hero__wa-icon"
                />
                <span class="contact-hero__wa-label"><?= $c['whatsapp_label'] ?></span>
                <span class="contact-hero__wa-number" dir="ltr"><?= $c['whatsapp_number'] ?></span>
              </a>
            </div>
          </div>
        </div>
      </section>
      <!-- /contact-hero -->
    </main>


<?php include __DIR__ . "/includes/footer.php"; ?>
