<?php
/**
 * Language resolution, dictionaries and URL helpers.
 *
 * The site renders from a single set of templates. English is served from the
 * site root; Arabic lives under /ar/, which .htaccess rewrites back onto the
 * same script with ?lang=ar. Nothing is duplicated per language — only the
 * strings in lang/ and content/ differ.
 */

const SUPPORTED_LANGS = ['en', 'ar'];
const DEFAULT_LANG    = 'en';

// ─── Active language ─────────────────────────────────────────────────────────
$lang = DEFAULT_LANG;
if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
  $lang = $_GET['lang'];
}
$dir = ($lang === 'ar') ? 'rtl' : 'ltr';

// ─── Site base path ──────────────────────────────────────────────────────────
// Every asset and internal link is written relative to $BASE rather than to the
// current document, so it resolves the same from /about.php and from the
// rewritten /ar/about.php (where the browser's idea of "here" is one level
// deeper than the script that actually runs).
$BASE = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';

// ─── Dictionary ──────────────────────────────────────────────────────────────
// Shared chrome only (nav, header, footer, buttons). Page prose lives in
// content/<lang>/<page>.php and is pulled in by content() below.
$LANG_STRINGS = require __DIR__ . "/../lang/{$lang}.php";

/**
 * Look up a shared UI string by dot path, e.g. t('nav.about').
 *
 * Values may contain inline markup (translators need <br> and <strong> in
 * addresses and headings), so callers echo the result raw. Anything that comes
 * from outside these files must still be escaped by the caller.
 */
function t(string $key, ?string $fallback = null): string
{
  $node = $GLOBALS['LANG_STRINGS'];
  foreach (explode('.', $key) as $segment) {
    if (!is_array($node) || !array_key_exists($segment, $node)) {
      return $fallback ?? $key;
    }
    $node = $node[$segment];
  }
  return is_string($node) ? $node : ($fallback ?? $key);
}

/**
 * Same lookup as t(), but returns whatever is at the key — used where a
 * dictionary entry is a list rather than a string, e.g. tv('address.branches').
 */
function tv(string $key, array $fallback = []): array
{
  $node = $GLOBALS['LANG_STRINGS'];
  foreach (explode('.', $key) as $segment) {
    if (!is_array($node) || !array_key_exists($segment, $node)) {
      return $fallback;
    }
    $node = $node[$segment];
  }
  return is_array($node) ? $node : $fallback;
}

/**
 * Load a page's content array, falling back to English for any page that has
 * not been translated yet (so a missing file degrades instead of fatals).
 */
function content(string $page): array
{
  $file = __DIR__ . "/../content/{$GLOBALS['lang']}/{$page}.php";
  if (!is_file($file)) {
    $file = __DIR__ . '/../content/' . DEFAULT_LANG . "/{$page}.php";
  }
  return is_file($file) ? require $file : [];
}

/** Absolute path to a static asset. */
function asset(string $path): string
{
  return $GLOBALS['BASE'] . ltrim($path, '/');
}

/**
 * Absolute path to an internal page, carrying the active language. Fragments
 * are preserved: url('about.php#board') → /ar/about.php#board.
 */
function url(string $path): string
{
  $prefix = ($GLOBALS['lang'] === DEFAULT_LANG) ? '' : $GLOBALS['lang'] . '/';
  return $GLOBALS['BASE'] . $prefix . ltrim($path, '/');
}

/** The same page in the other language, for the header's language switch. */
function alternateUrl(string $targetLang): string
{
  $script = basename($_SERVER['SCRIPT_NAME']);
  $prefix = ($targetLang === DEFAULT_LANG) ? '' : $targetLang . '/';
  return $GLOBALS['BASE'] . $prefix . $script;
}

/** True when the active language reads right-to-left. */
function isRtl(): bool
{
  return $GLOBALS['dir'] === 'rtl';
}
