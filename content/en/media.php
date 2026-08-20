<?php
// Media page copy — English.
// Keys mirror content/ar/media.php exactly.
//
// The archive carousels were 200-odd lines of identical markup; they are data
// here instead, so a new year is a new entry rather than a copied block.

return [
  'page_title'    => 'Media — SME Development Fund',

  'brochure'      => 'Download SMEF<br />E-Brochure',
  'hero_title'    => 'Stories, News<br />&amp; Highlights',
  'hero_text'     => 'Welcome to the Media page of the SME Development Fund, where you
              can explore the latest news, updates, and highlights from our
              journey. This section offers a window into our key initiatives,
              partnerships, and success stories&mdash;from important
              announcements and event coverage to inspiring entrepreneur
              features and milestones&mdash;reflecting our commitment to
              transparency, engagement, and the continued growth of
              Oman&rsquo;s entrepreneurial ecosystem.',

  // Placeholder card copy — the same on every slide until real events land.
  'card_date'     => 'Date of the Event',
  'card_desc'     => 'Brief description of the event',
  'card_name'     => 'Name of Event Here',
  'card_name_alt' => 'Name of Event',

  // '<year> Archives' — %s is the year, which stays a Western numeral.
  'year_heading'  => '%s Archives',
  'older_label'   => 'Older archives',

  'archives' => [
    [
      'year'   => '2026',
      'name'   => 'card_name',
      'images' => [
        'archive-2026-thumb-lg-01.jpg',
        'archive-2026-thumb-sm-01.jpg',
        'archive-2026-thumb-sm-02.jpg',
      ],
    ],
    [
      'year'   => '2025',
      'name'   => 'card_name',
      'images' => [
        'archive-2025-thumb-sm-01.jpg',
        'archive-2025-thumb-sm-02.jpg',
        'archive-2025-thumb-lg-03.jpg',
      ],
    ],
    [
      'year'   => '2024',
      'name'   => 'card_name_alt',
      'images' => [
        'archive-2024-thumb-sm-01.jpg',
        'archive-2024-thumb-sm-02.jpg',
        'archive-2024-thumb-sm-03.jpg',
        'archive-2024-thumb-sm-04.jpg',
      ],
    ],
    [
      'year'   => '2023',
      'name'   => 'card_name_alt',
      'images' => [
        'archive-2024-thumb-sm-01.jpg',
        'archive-2024-thumb-sm-02.jpg',
        'archive-2024-thumb-sm-03.jpg',
        'archive-2024-thumb-sm-04.jpg',
      ],
    ],
  ],

  'older_years' => ['2022', '2021', '2020', '2019', '2018', '2017', '2016', '2015'],
];
