<?php
// Testimonials page copy — English.
// Keys mirror content/ar/testimonials.php exactly.
//
// The thumbnails and the large quotes are still placeholders repeated six
// times, so they are generated from counts rather than copied markup. When
// real client stories arrive, turn 'thumbs' and 'quotes' into lists of records.

return [
  'page_title'   => 'Testimonials — SME Development Fund',

  // "Page under construction" holding screen, shown while
  // $underConstruction is true in testimonials.php
  'soon' => [
    'eyebrow' => 'INMA Testimonials',
    'title'   => 'Success Stories in the Making',
    'notice'  => 'This page is currently under construction.',
    'text'    => 'We are preparing to share inspiring stories and experiences from<br />
                  the businesses and entrepreneurs we have supported along their journey.',
  ],

  'hero_title'   => 'Real stories from entrepreneurs supported by SME Development Fund',

  'testi_title'  => 'SME Development Fund Services',
  'testi_intro'  => 'Discover how SMEF has supported entrepreneurs and small businesses
            across Oman. These stories reflect the experiences of individuals
            and companies who have benefited from SMEF&rsquo;s financing,
            programs, and advisory support.',

  // Thumbnail placeholders
  'thumb_images' => [
    'testi-thumb-01.jpg',
    'testi-thumb-02.jpg',
    'testi-thumb-03.jpg',
    'testi-thumb-04.jpg',
    'testi-thumb-05.jpg',
    'testi-thumb-06.jpg',
  ],
  'client_name'  => 'Name of Client',
  'client_type'  => 'Business Type',
  'client_years' => 'X years SMEF Client',

  // Large quote placeholders — one per thumbnail
  'quote_image'  => 'testi-large-01.jpg',
  'quote_text'   => 'SMEF provided us
                    with the support we needed to grow our business with
                    confidence. The guidance and financing helped us take the
                    next step forward.',
  'quote_name'   => 'Name of Client Here',
  'quote_role'   => 'Business Owner,<br />XYZ Office Supplies',
  'quote_open'   => '&ldquo;',
  'quote_close'  => '&rdquo;',

  'supported_title' => 'Supported by<br />SME Development Fund<br />since 2018',
  // Placeholder body copy, three columns.
  'supported_cols'  => [
    [
      'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed
                diam nonummy nibh euismod tincidunt ut laoreet dolore magna
                aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nos',
      'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed
                diam nonummy nibh euismod tincidunt ut laoreet dolore magna
                aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nos',
    ],
    [
      'Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed
                diam nonummy nibh euismod tincidunt ut laoreet dolore magna
                aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nos.
                Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed
                diam nonummy nibh euismod tincidunt.',
      'Ut wisi enim ad minim veniam, quis nostrud exerci tation
                ullamcorper suscipit lobortis',
    ],
    [
      'nisl ut aliquip ex ea commodo consequat. Duis autem vel eum
                iriure dolor in hendrerit in vulputate velit esse molestie
                consequat, vel illum dolore eu feugiat.',
      'Nulla facilisis at vero eros et accumsan et iusto odio dignissim
                qui blandit praesent luptatum zzril delenit augue duis dolore te
                feugait nulla facilisi.',
    ],
  ],

  'cta_title' => 'Be one of our successful clientele!',
  'cta_text'  => 'SMEF remains committed to supporting entrepreneurs and contributing
            to the growth of a strong and sustainable SME sector in Oman..',
  'cta_btn'   => 'Click to Apply',
];
