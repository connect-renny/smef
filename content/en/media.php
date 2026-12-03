<?php
// Media page copy — English.
// Keys mirror content/ar/media.php exactly.

return [
  'page_title'    => 'Media — SME Development Fund',

  'brochure'      => 'Download SMEF<br />E-Brochure',
  'hero_title'    => 'Stories, News<br />&amp; Highlights',
  'hero_text'     => 'Welcome to the Media page of the INMA [SME Development Fund],
              where you can explore the latest news, updates, and highlights from
              our journey. This section offers a window into our key initiatives,
              partnerships, and success stories&mdash;from important
              announcements and event coverage to inspiring entrepreneur
              features and milestones&mdash;reflecting our commitment to
              transparency, engagement, and the continued growth of
              Oman&rsquo;s entrepreneurial ecosystem.',

  // Lead story — the photos are the same ones used on the home page.
  'story' => [
    'image'     => 'news-featured.jpg',
    'image_alt' => 'INMA team and guests on stage at the launch of Masar and Mazaya',
    'gallery'   => [
      ['image' => 'news-gallery-01.jpg', 'alt' => 'Presentation of a certificate at the launch event'],
      ['image' => 'news-gallery-02.jpg', 'alt' => 'Guests seated at the launch event'],
      ['image' => 'news-gallery-03.jpg', 'alt' => 'Speaker on stage announcing INMA&rsquo;s retail finance services'],
      ['image' => 'news-gallery-04.jpg', 'alt' => 'Speaker addressing the audience in front of partner logos'],
    ],
    'title'  => 'INMA [SME Development Fund] launches<br class="d-none d-lg-inline" />
              auto, consumer finance services',
    'source' => 'Muscat Daily - 11 Oct 2026',
    'text'   => [
      'The SME Development Fund (INMA) has expanded its services into retail
          finance with the launch of two new brands: Masar, offering auto
          finance, and Mazaya, providing consumer finance. The new services are
          aimed at salaried individuals in Oman, offering financing for
          vehicles and a range of personal needs.',
      'The launch was held under the patronage of H E Sultan bin Salim al
          Habsi, Minister of Finance, at the Tivoli Hotel in Muscat. The event
          was attended by Haitham al Salmi, chairman of INMA, board members,
          heads of leading banks in Oman and other dignitaries.',
      'The move extends INMA&rsquo;s experience in financing Oman&rsquo;s
          entrepreneurial and small and medium-sized enterprise (SME) ecosystem
          into the retail finance segment. It also responds to changing
          customer expectations and growing demand for convenient, simple and
          fully digital financial services.',
      'Masar Auto Finance offers financing for new and pre-owned vehicles,
          while Mazaya Consumer Finance covers a range of personal needs,
          including electronics, furniture, jewellery, healthcare and travel.
          The services also include Islamic finance options, giving customers a
          wider choice of financing solutions.',
      'Sheikh Salah Hilal Al Maawali, Chief Executive Officer of INMA, said the
          launch marked an important step in the fund&rsquo;s development and
          reflected its commitment to meeting Oman&rsquo;s growing financial
          needs.',
      '&ldquo;Our offerings are also aimed at the younger generation who are
          seeking a more digital environment. Through Masar and Mazaya, our aim
          is to create a financing experience that removes unnecessary
          complexity, gives customers greater choice and uses technology in
          ways that genuinely make their lives easier,&rdquo; he said.',
      'INMA is also bringing financing closer to the point of purchase through
          its network of associate partners. Its collaboration with Digital Mall
          integrates product discovery and financing, allowing customers to
          explore cars and consumer products and access financing options
          through a single digital journey.',
      'As part of the initiative, INMA introduced Digital Mall as a partner
          supporting its efforts to serve Oman&rsquo;s SME sector. The platform
          provides a digital marketplace where customers can explore vehicles
          and consumer durables from home or any other location.',
      'Ahmed Azri, Chief Executive Officer of Digital Mall, demonstrated the
          platform, which allows customers to browse new and pre-owned cars, as
          well as other products, and explore financing options from INMA
          online.',
    ],
  ],

  'award' => [
    'images' => [
      ['image' => 'award-01.jpg', 'shape' => 'portrait',  'alt' => 'The Alam Al-Iktisaad award trophy'],
      ['image' => 'award-02.jpg', 'shape' => 'landscape', 'alt' => 'INMA receiving the award on stage'],
    ],
    'title' => 'SME Development Fund Honoured at Alam Al-Iktisaad Awards 2026',
    'text'  => [
      'INMA [SME Development Fund] has been recognised at the Alam
          Al-Iktisaad Awards 2026, receiving the award for &ldquo;<strong>Operational
          Excellence in SME Finance &amp; Enterprise Growth</strong>.&rdquo;',
      'The recognition reflects SMEF&rsquo;s continued commitment to supporting
          Oman&rsquo;s small and medium enterprises through accessible
          financing solutions, operational excellence, and initiatives that
          enable entrepreneurs and businesses to establish, grow, and
          contribute to the Sultanate&rsquo;s economic development.',
      'The award reinforces SMEF&rsquo;s role in advancing a stronger and more
          sustainable SME ecosystem in Oman, while supporting enterprise growth
          and the broader objectives of Oman Vision 2040.',
    ],
  ],

  // '<year> Archives' — %s is the year, which stays a Western numeral.
  'year_heading'   => '%s Archives',
  'archives_label' => 'News archives by year',
  // Every year links to the existing news page for now; swap in per-year
  // archive pages once they exist.
  'archive_url'    => 'https://www.smefoman.com/news-main.php',
  'archive_years'  => ['2026', '2025', '2024', '2023', '2022', '2021', '2020', '2019', '2018', '2017', '2016', '2015'],
];
