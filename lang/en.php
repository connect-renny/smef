<?php
/**
 * Shared chrome strings — header, navigation, footer, common buttons.
 * Page prose lives in content/en/<page>.php.
 */

return [
  'site' => [
    'name'        => 'SME Development Fund',
    'short'       => 'SMEF',
    'logo_alt'    => 'SMEF Inma',
    'home_label'  => 'SMEF — Home',
    'description' => 'SME Development Fund (SMEF) — Empowering Omani entrepreneurs and building sustainable businesses.',
  ],

  'lang' => [
    'switch_label' => 'العربية',
    'switch_title' => 'Switch to Arabic',
  ],

  'nav' => [
    'label'        => 'Main navigation',
    'mobile_label' => 'Mobile navigation',
    'home'         => 'Home Page',
    'about'        => 'About INMA',
    'products'     => 'INMA Products',
    'services'     => 'Special Initiatives',
    'testimonials' => 'Testimonials',
    'media'        => 'Media Page',
    'careers'      => 'Careers',
    'contact'      => 'Contact INMA',
    'open_menu'    => 'Open menu',
    'close_menu'   => 'Close menu',
  ],

  'contact' => [
    'phone'  => '+968 22344000',
    'email'  => 'info@smefoman.com',
    'hours'  => '8:00 am to 4:30 pm',
    // Online facility application (external), used by every Apply button
    'apply_url' => 'https://services.smef.online/online-application',
  ],

  // Held as separate lines rather than one prose block so each template can
  // set its own line breaks without the address being written out twice.
  'address' => [
    'title'       => 'Contact Us',
    'head_office' => 'Head Office',
    'org'         => 'SME Development Fund',
    'pobox'       => 'PO BOX 119, PC 103',
    'country'     => 'Sultanate of Oman',
    'floor'       => 'Fifth Floor, Block V',
    'mall'        => 'Panorama Mall',
    'district'    => 'Al Ghubrah',
    'tel_label'   => 'Tel',
    'email_label' => 'E-mail',
    'map_label'   => 'SME Development Fund map location',
    'map_title'   => 'SME Development Fund location map',
    'map_open'    => 'Open in Google Maps',
    'branches'    => [
      [
        'name'    => 'Sohar Branch',
        'map'     => 'https://maps.google.com/?q=24.360649,56.721455',
        'person'  => 'Ali Al Farsi:',
        'numbers' => '9609 6175',
      ],
      [
        'name'    => 'Salalah Branch',
        'map'     => 'https://maps.google.com/?q=17.016903,54.095879',
        'person'  => 'Manoj Nallamsetty:',
        'numbers' => '7934 5874<br />Landline: 2329 2419',
      ],
    ],
  ],

  'social' => [
    'facebook'  => 'Facebook',
    'twitter'   => 'X (Twitter)',
    'instagram' => 'Instagram',
    'links'     => 'Social links',
  ],

  'search' => [
    'label'       => 'Search',
    'placeholder' => 'Search',
  ],

  'loader' => [
    'aria'    => 'Loading page',
    'loading' => 'Loading',
  ],

  'footer' => [
    'title'        => 'Quick Links',
    'nav_label'    => 'Footer navigation',
    'home'         => 'Home',
    'about'        => 'About Us',
    'vision'       => 'Vision &amp; Mission',
    'board'        => 'Board of Directors',
    'management'   => 'Management',
    'shareholders' => 'Shareholders',
    'initiatives'  => 'Special Initiatives',
    'news'         => 'News &amp; Articles',
    'careers'      => 'Careers',
    'contact'      => 'Contact Us',
    'application'  => 'Facility Application Form',
    'copyright'    => 'Copyright &copy; 2026 SMEF. All rights reserved. Powered by ADventz',
    'apply_alt'    => 'Financing Made Simple — Click Here to Apply',
  ],

  'common' => [
    'back_to_top' => 'Back to top',
    'read_more'   => 'Read More',
    'learn_more'  => 'Learn More',
    'view_all'    => 'View All',
    'apply_now'   => 'Apply Now',
    'close'       => 'Close',
    'previous'    => 'Previous',
    'next'        => 'Next',
  ],
];
