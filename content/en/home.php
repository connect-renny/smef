<?php
// Home page copy — English.
// Keys mirror content/ar/home.php exactly.

return [
  'page_title'    => 'SME Development Fund',

  // Line breaks follow the design; the hero script keeps them when it splits
  // the heading into words.
  'hero_title'    => 'Empowering ideas<br /> through funding,<br /> development,<br /> and guidance',

  'intro_title'   => 'Welcome to INMA [SME Development Fund]',
  // One entry per paragraph.
  'intro_text'    => [
    '<strong>INMA [SME Development Fund]</strong> supports the growth of small
            and medium enterprises across the Sultanate of Oman. Through
            structured financing, development programs, and advisory support,
            INMA works closely with entrepreneurs to build sustainable and
            successful businesses.',
    'Over the past decade, INMA has supported more than 1,000 businesses
            in their expansion, growth and diversification, helping them achieve
            long-term sustainability.',
  ],

  // Two alternating feature rows; the second is the reversed layout.
  'featured' => [
    [
      'image' => 'featured-product.jpg',
      'alt'   => 'INMA advisors reviewing financing documents with an entrepreneur',
      'label' => '[ Featured Product ]',
      'title' => 'Financing Solutions<br class="d-none d-lg-inline" />
                    for Growing Businesses',
      'text'  => 'INMA [SMEF] offers tailor-made financing solutions designed to
                    support entrepreneurs at different stages of their business
                    journey, helping them expand, innovate, diversify and achieve
                    long-term sustainability.',
      'cta'   => 'View Products',
      'href'  => 'products.php',
    ],
    [
      'image' => 'featured-services.jpg',
      'alt'   => 'INMA staff assisting a business owner at a desk',
      'label' => '[ Featured Services ]',
      'title' => 'Supporting Businesses<br class="d-none d-lg-inline" />
                    Beyond Funding',
      'text'  => 'In addition to financing, INMA [SMEF] provides advisory
                    services, training programs, and ongoing support to help
                    entrepreneurs strengthen their business operations and achieve
                    sustainable growth.',
      'cta'   => 'View Services',
      'href'  => 'services.php',
    ],
  ],

  'success_alt'    => 'An INMA-supported business owner with a worker on his factory floor',
  'success_label'  => '[ Featured Success Story ]',
  // The opening quote mark hangs in the margin (see .success__quote).
  'success_quote'  => '<span class="success__mark">&ldquo;</span>From Business<br />
              Ambitions to<br /> Success Stories<br /> with INMA&rdquo;',

  'news_title'    => 'Latest News &amp; Updates',
  'news_subtitle' => 'Stay informed with INMA&rsquo;s latest initiatives, programs, and
              activities.',

  // Featured story: lead photo, a strip of event photos, then the story.
  'news_image'     => 'news-featured.jpg',
  'news_image_alt' => 'INMA team and guests on stage at the launch of Masar and Mazaya',
  'news_gallery'   => [
    ['image' => 'news-gallery-01.jpg', 'alt' => 'Presentation of a certificate at the launch event'],
    ['image' => 'news-gallery-02.jpg', 'alt' => 'Guests seated at the launch event'],
    ['image' => 'news-gallery-03.jpg', 'alt' => 'Speaker on stage announcing INMA&rsquo;s retail finance services'],
    ['image' => 'news-gallery-04.jpg', 'alt' => 'Speaker addressing the audience in front of partner logos'],
  ],
  'news_story_title' => 'INMA [SME Development Fund] launches<br class="d-none d-lg-inline" />
              auto, consumer finance services',
  'news_story_text'  => [
    'The launch was held under the patronage of H E Sultan bin Salim al Habsi,
            Minister of Finance, at the Tivoli Hotel in Muscat. The event was
            attended by Haitham al Salmi, chairman of INMA, board members, heads
            of leading banks in Oman and other dignitaries.',
    'The move extends INMA&rsquo;s experience in financing Oman&rsquo;s
            entrepreneurial and small and medium-sized enterprise (SME) ecosystem
            into the retail finance segment. It also responds to changing customer
            expectations and growing demand for convenient, simple and fully
            digital financial services.',
  ],

  'faq_title'    => 'Frequently Asked Questions',
  'faq_subtitle' => 'Find answers to commonly asked questions about INMA [SME Development
              Fund], including our products, services, and how we support
              entrepreneurs across Oman.',
  'faq' => [
    [
      'q' => 'What is INMA [SME Development Fund]?',
      'a' => 'The INMA [SME Development Fund] is an Omani fund dedicated
                    to empowering entrepreneurs and supporting the growth of
                    small and medium enterprises across the Sultanate through
                    financing, development programs, and advisory support.',
    ],
    [
      'q' => 'Who can apply for INMA loan facilities?',
      'a' => 'Omani entrepreneurs and registered small and medium
                    enterprises looking to start, expand, or strengthen their
                    businesses can apply for INMA support.',
    ],
    [
      'q' => 'What types of support does INMA provide?',
      'a' => 'INMA provides tailored financing, development programs,
                    training, and ongoing advisory services designed to support
                    businesses at every stage of their journey.',
    ],
    [
      'q' => 'Does INMA only provide funding?',
      'a' => 'No. Beyond funding, INMA offers advisory services, training
                    programs, and continuous support to help entrepreneurs build
                    sustainable and successful businesses.',
    ],
    [
      'q' => 'How can I apply for INMA programs or financing?',
      'a' => 'You can apply through our facility application form or by
                    contacting our team directly, who will guide you through the
                    requirements and process.',
    ],
    [
      'q' => 'What sectors does INMA support?',
      'a' => 'INMA supports a wide range of sectors across the Omani
                    economy, prioritising enterprises with strong growth
                    potential and lasting economic impact.',
    ],
    [
      'q' => 'Is there a minimum or maximum funding amount?',
      'a' => 'Funding amounts vary based on the business stage, sector,
                    and needs. Our team will help determine the most suitable
                    option for your enterprise.',
    ],
    [
      'q' => 'How long does the application process take?',
      'a' => 'Processing time depends on the program and completeness of
                    your application. Our team works to review and respond as
                    efficiently as possible.',
    ],
    [
      'q' => 'How can I contact INMA for more information?',
      'a' => 'You can reach us by phone at <span dir="ltr">+968 22344000</span>, by email at
                    <span dir="ltr">info@smefoman.com</span>, or by visiting our head office in Muscat
                    during working hours.',
    ],
  ],
];
