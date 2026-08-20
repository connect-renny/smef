<?php
// Shared page head includes
require_once __DIR__ . '/lang.php';

if (!isset($pageTitle)) {
  $pageTitle = t('site.name');
}
if (!isset($pageDescription)) {
  $pageDescription = t('site.description');
}
if (!isset($pageStyles)) {
  $pageStyles = '';
}
$currentScript = basename($_SERVER['SCRIPT_NAME']);

// The home page opens with the preloader, so it skips the cross-fade; every
// other page fades its <main> in. Set here rather than from script so the
// entrance still runs with JavaScript disabled.
$htmlClass = (isset($activePage) && $activePage === 'home') ? '' : 'has-page-fade';
?>
<!doctype html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>"<?= $htmlClass ? ' class="' . $htmlClass . '"' : '' ?>>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <meta
      name="description"
      content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>"
    />
    <meta name="author" content="SMEF" />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Each language has its own crawlable URL; point search engines at both. -->
    <?php foreach (SUPPORTED_LANGS as $altLang): ?>
    <link rel="alternate" hreflang="<?= $altLang ?>" href="<?= alternateUrl($altLang) ?>" />
    <?php endforeach; ?>
    <link rel="alternate" hreflang="x-default" href="<?= alternateUrl(DEFAULT_LANG) ?>" />

    <!-- Favicons -->
    <link rel="icon" href="<?= asset('favicon.ico') ?>" sizes="32x32" />
    <link rel="apple-touch-icon" href="<?= asset('favicon.ico') ?>" />

    <!-- Bootstrap Icon -->
    <link href="<?= asset('assets/css/bootstrap-icons.min.css') ?>" rel="stylesheet" />
    <!-- Bootstrap core CSS. The RTL build is deliberately not loaded: the only
         Bootstrap classes this site uses are container/row/col-12 and a couple
         of display helpers, none of which are direction-sensitive. -->
    <link href="<?= asset('assets/css/bootstrap.min.css') ?>" rel="stylesheet" />

    <link href="<?= asset('assets/css/swiper-bundle.css') ?>" rel="stylesheet" />
    <link href="<?= asset('assets/css/aos.css') ?>" rel="stylesheet" />

    <!-- Custom styles for this template.
         ?v=<mtime> busts the browser cache whenever the stylesheet is rebuilt,
         so a fresh compile always shows up without a hard reload.
         The stylesheet is direction-agnostic (CSS logical properties), so both
         languages share it — only the Arabic typography block below differs. -->
    <link
      href="<?= asset('assets/css/style.css') ?>?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: time() ?>"
      rel="stylesheet"
    />
    <?= $pageStyles ?>
  </head>
  <body<?= isRtl() ? ' class="is-rtl"' : '' ?>>
