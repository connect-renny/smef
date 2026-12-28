<?php
// News archive copy — English.
// Keys mirror content/ar/archive.php exactly.
//
// The stories themselves are not repeated here: they are read from the Media
// page copy (content/en/media.php), so a story is written once and appears on
// both pages. To archive a new story, add it to 'stories' below with the year
// it belongs to and point it at its text.

$m = content('media');

return [
  'page_title'   => 'News Archive — SME Development Fund',

  'crumb_media'  => 'Media',
  'crumb_label'  => 'Breadcrumb',
  // '<year> Archives' — same wording as the year links on the Media page.
  'year_heading' => $m['year_heading'],
  'years_label'  => $m['archives_label'],
  'archive_years'=> $m['archive_years'],

  'intro'        => 'News, announcements and milestones from INMA [SME Development
              Fund], gathered by year.',
  // %d is the number of stories in the chosen year.
  'count_one'    => '%d story',
  'count_many'   => '%d stories',

  'empty_title'  => 'Nothing archived for %s yet',
  'empty_text'   => 'Stories from this year will appear here once they are added.
              In the meantime, take a look at our most recent news.',
  'empty_button' => 'View %s Archives',

  'read_story'   => 'Read Story',
  'back_to_year' => 'Back to %s Archives',
  'more_title'   => 'More From the Archive',
  'photos_label' => 'Event photos',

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
