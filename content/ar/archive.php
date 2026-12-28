<?php
// News archive copy — Arabic.
// Keys mirror content/en/archive.php exactly.
// الترجمة أولية — بانتظار مراجعة العميل.
//
// The stories are read from the Media page copy (content/ar/media.php).

$m = content('media');

return [
  'page_title'   => 'أرشيف الأخبار — صندوق تنمية المؤسسات الصغيرة والمتوسطة',

  'crumb_media'  => 'الصفحة الإعلامية',
  'crumb_label'  => 'مسار التنقل',
  'year_heading' => $m['year_heading'],
  'years_label'  => $m['archives_label'],
  'archive_years'=> $m['archive_years'],

  'intro'        => 'أخبار وإعلانات وإنجازات إنماء [صندوق تنمية المؤسسات الصغيرة
              والمتوسطة]، مرتّبة حسب السنة.',
  'count_one'    => 'خبر واحد',
  // Arabic plurals change with the number (خبران، أخبار، خبرًا), so the
  // count is phrased in a form that reads correctly for any number.
  'count_many'   => 'عدد الأخبار: %d',

  'empty_title'  => 'لا توجد أخبار مؤرشفة لعام %s بعد',
  'empty_text'   => 'ستظهر أخبار هذا العام هنا فور إضافتها. وفي الأثناء، يمكنكم
              الاطلاع على أحدث أخبارنا.',
  'empty_button' => 'عرض أرشيف %s',

  'read_story'   => 'اقرأ الخبر',
  'back_to_year' => 'العودة إلى أرشيف %s',
  'more_title'   => 'المزيد من الأرشيف',
  'photos_label' => 'صور الفعالية',

  'stories' => [
    [
      'slug'    => 'masar-mazaya-launch',
      'year'    => '2026',
      'source'  => $m['story']['source'],
      'title'   => $m['story']['title'],
      'image'   => 'assets/images/' . $m['story']['image'],
      'alt'     => $m['story']['image_alt'],
      'gallery' => array_map(
        fn ($p) => ['image' => 'assets/images/' . $p['image'], 'alt' => $p['alt']],
        $m['story']['gallery']
      ),
      'text'    => $m['story']['text'],
    ],
    [
      'slug'    => 'alam-al-iktisaad-award-2026',
      'year'    => '2026',
      'source'  => '',
      'title'   => $m['award']['title'],
      'image'   => 'assets/images/media/' . $m['award']['images'][1]['image'],
      'alt'     => $m['award']['images'][1]['alt'],
      'gallery' => [
        ['image' => 'assets/images/media/' . $m['award']['images'][0]['image'], 'alt' => $m['award']['images'][0]['alt']],
      ],
      'text'    => $m['award']['text'],
    ],
  ],
];
