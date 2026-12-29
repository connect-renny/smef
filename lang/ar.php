<?php
/**
 * Arabic chrome strings. Only wording from the client's INMA-Website-Arabic.docx
 * goes here; a key left out shows the English string from lang/en.php.
 *
 * Numerals stay Western (123) throughout, per the site's house style.
 */

return [
  'site' => [
    'name'        => 'صندوق تنمية المؤسسات الصغيرة والمتوسطة',
    'short'       => 'الصندوق',
    'logo_alt'    => 'إنماء',
    'description' => 'يدعم إنماء [صندوق تنمية المؤسسات الصغيرة والمتوسطة] نمو المؤسسات الصغيرة والمتوسطة في جميع أنحاء سلطنة عُمان.',
  ],

  'lang' => [
    'switch_label' => 'English',
    'switch_title' => 'Switch to English',
  ],

  'nav' => [
    'home'         => 'الصفحة الرئيسية',
    'about'        => 'نبذة عن إنماء',
    'products'     => 'منتجات إنماء',
    'services'     => 'المبادرات الخاصة',
    'testimonials' => 'قصص النجاح',
    'media'        => 'الصفحة الإعلامية',
    'careers'      => 'الوظائف',
    'contact'      => 'التواصل مع إنماء',
  ],

  'contact' => [
    'phone'  => '+968 22344000',
    'email'  => 'info@smefoman.com',
    // Online facility application (external), used by every Apply button
    'apply_url' => 'https://services.smef.online/online-application',
  ],

  // Held as separate lines rather than one prose block so each template can
  // set its own line breaks without the address being written out twice.
  'address' => [
    'title'       => 'اتصلوا بنا',
    'head_office' => 'المقر الرئيسي',
    'org'         => 'صندوق تنمية المؤسسات الصغيرة والمتوسطة',
    'pobox'       => 'ص.ب. 119، الرمز البريدي 103',
    'country'     => 'سلطنة عُمان',
    'floor'       => 'الطابق الخامس، المبنى V',
    'mall'        => 'بانوراما مول',
    'district'    => 'الغبرة',
    'tel_label'   => 'هاتف',
    'email_label' => 'البريد الإلكتروني',
    'branches'    => [
      [
        'name'    => 'فرع صحار',
        'map'     => 'https://maps.google.com/?q=24.360649,56.721455',
        'person'  => 'علي الفارسي:',
        'numbers' => '<span dir="ltr">9609 6175</span>',
      ],
      [
        'name'    => 'فرع صلالة',
        'map'     => 'https://maps.google.com/?q=17.016903,54.095879',
        'person'  => 'مانوج نالامسيتي:',
        'numbers' => '<span dir="ltr">7934 5874</span><br />الهاتف الأرضي: <span dir="ltr">2329 2419</span>',
      ],
    ],
  ],

  'footer' => [
    'home'         => 'الصفحة الرئيسية',
    'about'        => 'نبذة عن إنماء',
    'board'        => 'مجلس الإدارة',
    'management'   => 'فريق الإدارة التنفيذية',
    'shareholders' => 'المساهمون',
    'initiatives'  => 'المبادرات الخاصة',
    'careers'      => 'الوظائف',
    'contact'      => 'اتصلوا بنا',
    'application'  => 'استمارة طلب التسهيلات التمويلية',
    'apply_alt'    => 'التمويل أصبح أسهل — اضغطوا هنا للتقديم',
  ],

  'common' => [
    'learn_more'  => 'اعرف المزيد',
  ],
];
