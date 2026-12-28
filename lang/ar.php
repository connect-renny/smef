<?php
/**
 * Arabic chrome strings. Mirrors the key structure of lang/en.php exactly —
 * when you add a key there, add it here too.
 *
 * Numerals stay Western (123) throughout, per the site's house style.
 */

return [
  'site' => [
    'name'        => 'صندوق تنمية المؤسسات الصغيرة والمتوسطة',
    'short'       => 'الصندوق',
    'logo_alt'    => 'إنماء',
    'home_label'  => 'الصندوق — الصفحة الرئيسية',
    'description' => 'صندوق تنمية المؤسسات الصغيرة والمتوسطة — تمكين رواد الأعمال العُمانيين وبناء مؤسسات مستدامة.',
  ],

  'lang' => [
    'switch_label' => 'English',
    'switch_title' => 'التحويل إلى الإنجليزية',
  ],

  'nav' => [
    'label'        => 'القائمة الرئيسية',
    'mobile_label' => 'قائمة الهاتف',
    'home'         => 'الصفحة الرئيسية',
    'about'        => 'نبذة عن إنماء',
    'products'     => 'منتجات إنماء',
    'services'     => 'المبادرات الخاصة',
    'testimonials' => 'قصص النجاح',
    'media'        => 'الصفحة الإعلامية',
    'careers'      => 'الوظائف',
    'contact'      => 'التواصل مع إنماء',
    'open_menu'    => 'فتح القائمة',
    'close_menu'   => 'إغلاق القائمة',
  ],

  'contact' => [
    'phone'  => '+968 22344000',
    'email'  => 'info@smefoman.com',
    'hours'  => '8:00 ص - 4:30 م',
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
    'map_label'   => 'موقع صندوق تنمية المؤسسات الصغيرة والمتوسطة على الخريطة',
    'map_title'   => 'خريطة موقع صندوق تنمية المؤسسات الصغيرة والمتوسطة',
    'map_open'    => 'افتح في خرائط Google',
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

  'social' => [
    'facebook'  => 'فيسبوك',
    'twitter'   => 'إكس (تويتر)',
    'instagram' => 'إنستغرام',
    'links'     => 'روابط التواصل الاجتماعي',
  ],

  'search' => [
    'label'       => 'بحث',
    'placeholder' => 'بحث',
  ],

  'loader' => [
    'aria'    => 'جارٍ تحميل الصفحة',
    'loading' => 'جارٍ التحميل',
  ],

  'footer' => [
    'title'        => 'روابط سريعة',
    'nav_label'    => 'روابط التذييل',
    'home'         => 'الرئيسية',
    'about'        => 'نبذة عن إنماء',
    'vision'       => 'الرؤية والرسالة',
    'board'        => 'مجلس الإدارة',
    'management'   => 'الإدارة التنفيذية',
    'shareholders' => 'المساهمون',
    'initiatives'  => 'المبادرات الخاصة',
    'news'         => 'الأخبار والمقالات',
    'careers'      => 'الوظائف',
    'contact'      => 'اتصلوا بنا',
    'application'  => 'استمارة طلب التمويل',
    'copyright'    => 'جميع الحقوق محفوظة &copy; 2026 صندوق تنمية المؤسسات الصغيرة والمتوسطة. تطوير ADventz',
    'apply_alt'    => 'التمويل أصبح أسهل — اضغطوا هنا للتقديم',
  ],

  'common' => [
    'back_to_top' => 'العودة إلى الأعلى',
    'read_more'   => 'اقرأ المزيد',
    'learn_more'  => 'اعرف المزيد',
    'view_all'    => 'عرض الكل',
    'apply_now'   => 'قدّموا الآن',
    'close'       => 'إغلاق',
    'previous'    => 'السابق',
    'next'        => 'التالي',
  ],
];
