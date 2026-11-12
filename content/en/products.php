<?php
// Products page copy — English.
// Keys mirror content/ar/products.php exactly.
//
// Every product row shares one markup template; 'modifiers' carries the layout
// and colour variant, and the optional 'modal_title' overrides the heading in
// the narrow modal panel where the row title would wrap badly.

return [
  'page_title'  => 'SMEF Products — SME Development Fund',

  'hero_title'  => 'The<br />Right Financing<br />for the Right<br />Opportunity',

  'intro_title' => 'INMA (SME Development Fund) Products',
  'intro_text'  => [
    'INMA, SME Development Fund [SMEF] provides a comprehensive range of
            financing solutions to support entrepreneurs, businesses, and
            individuals at every stage of their journey.',
    'For business expansion, growth, diversification to personal
            financing needs, our flexible facilities are designed to help turn
            ambitions into lasting success.',
  ],

  'commercial' => [
    'id'    => 'commercial-finance',
    'title' => 'Commercial Finance',
    'stages' => [
      [
        'id'           => 'lease-finance',
        'modifiers'    => 'products-stage--reverse products-stage--featured',
        'image'        => 'product-lease-finance.jpg',
        'alt'          => 'SMEF advisors reviewing equipment being delivered to a café',
        'modal_img'    => 'modal-lease-finance.jpg',
        'modal_accent' => 'red',
        'title'        => 'Lease<br />Finance',
        'text'         => 'Acquire machinery, equipment, vehicles, Plant &amp; Machineries
                or any other assets for your business need through our flexible
                lease financing products.',
        'full'         => 'Buy your plant &amp; machinery, heavy equipment, vehicles or
                  other assets for your business with the help of our flexible
                  Lease Finance options. Flexible repayment terms allow you to
                  manage your cash flow more effectively throughout the
                  financing period. This facility is ideal for businesses
                  looking for expansion, diversification, etc., while
                  maintaining financial liquidity. Whether you are establishing
                  a new venture or upgrading existing equipment, INMA&rsquo;s flexible
                  Lease Finance provides tailor-made financing solutions.',
      ],
      [
        'id'           => 'sale-lease-back',
        'modifiers'    => 'products-stage--green',
        'image'        => 'product-sale-lease.jpg',
        'alt'          => 'Engineers inspecting plant machinery on a factory floor',
        'modal_img'    => 'modal-sale-lease.jpg',
        'modal_accent' => 'green',
        'title'        => 'Sale &amp;<br />Lease Back',
        'text'         => 'Unlock your already utilized capital for your existing business
                by way of refinancing, allowing you to improve your cash flow
                while continuing to use your assets.',
        'full'         => 'Unlock the value of your existing investments in business
                  assets without interrupting your operations. Through our Sale
                  &amp; Lease Back facility, you can refinance your owned
                  assets, converting them into immediate working capital while
                  continuing to use them in your business. This solution helps
                  improve liquidity and strengthens your cash flow without
                  sacrificing productivity. The released capital can be
                  reinvested into your business operations for growth,
                  expansion, new opportunities, operational improvements, etc.
                  It is an effective financing option for businesses seeking
                  greater financial flexibility while maximizing the value of
                  their existing assets.',
      ],
      [
        'id'           => 'working-capital',
        'modifiers'    => 'products-stage--reverse',
        'image'        => 'product-working-capital.jpg',
        'alt'          => 'Boutique owner managing invoices and cash flow',
        'modal_img'    => 'modal-working-capital.jpg',
        'modal_accent' => 'gray',
        'modal_title'  => 'Working<br />Capital<br />Facilities',
        'title'        => 'Working Capital<br />Facilities',
        'text'         => 'Access short-term &amp; long term financing to support your
                day-to-day business operations, manage cash flow, and meet your
                operational expenses.',
        'full'         => 'Working Capital Facilities at INMA offer many tailor-made
                  options suitable for your short-term or long-term needs.
                  Maintain healthy cash flow and keep your business operating
                  smoothly with our Working Capital Facilities. This financing
                  solution provides the funds needed to cover your day-to-day
                  operational expenses such as inventory purchases, salaries,
                  supplier payments, and other business requirements. Having
                  readily available working capital, allows your business to
                  respond quickly to market opportunities as well as seasonal
                  demands. It also helps bridge temporary cash flow gaps without
                  disrupting daily operations.',
      ],
      [
        'id'           => 'bill-discounting',
        'modifiers'    => 'products-stage--featured',
        'image'        => 'product-bill-discounting.jpg',
        'alt'          => 'Bank officer assisting a customer with invoice financing',
        'modal_img'    => 'modal-bill-discounting.jpg',
        'modal_accent' => 'red',
        'title'        => 'Bill<br />Discounting',
        'text'         => 'Improve your cash flow by receiving immediate financing against
                approved invoices or receivables instead of waiting for your
                customer payments.',
        'full'         => 'Improve your cash flow by converting outstanding invoices into
                  immediate working capital. The Bill Discounting facility
                  allows businesses to access funds before customer payments are
                  due, reducing the waiting period for receivables. This enables
                  you to maintain smooth business operations and meet financial
                  commitments without delay while offering credit periods to
                  your important and large customers. Faster access to cash
                  improves your liquidity while supporting business continuity
                  and growth. It is an efficient financing solution for
                  companies with regular credit sales.',
      ],
      [
        'id'           => 'murabaha',
        'modifiers'    => 'products-stage--reverse products-stage--green',
        'image'        => 'product-murabaha.jpg',
        'alt'          => 'Business owner shaking hands with an advisor after signing',
        'modal_img'    => 'modal-islamic-finance.jpg',
        'modal_accent' => 'green',
        'modal_title'  => 'Murabaha,<br />Islamic<br />Finance',
        'title'        => 'Murabaha, <br> Islamic Finance',
        'text'         => 'A Shari&rsquo;ah-compliant financing solution that enables your
                businesses to acquire assets through a transparent financing
                arrangement.',
        'full'         => 'Murabaha is our non-conventional financing facility that is
                  Shari&rsquo;ah-compliant. This financing solution is designed for
                  businesses seeking financing in a Shari&rsquo;ah-compliant manner.
                  Under this arrangement, the required asset is purchased by
                  INMA and sold to the customer at a transparent, pre-agreed
                  profit margin with flexible repayment terms. The financing
                  structure ensures clarity, fairness, and in compliance with
                  Sharia compliant principles. It enables businesses to acquire
                  equipment, machinery, vehicles, and other assets without
                  conventional interest-based financing. Murabaha offers a
                  trusted and ethical financing solution that supports
                  sustainable business growth.',
      ],
      [
        // No "Learn More" and no modal — this row is copy only.
        'id'        => 'non-funded',
        'modifiers' => 'products-stage--plain',
        'image'     => 'product-non-funded.jpg',
        'alt'       => 'Fleet operator discussing logistics beside delivery vans',
        'title'     => 'Non-Funded<br />Facilities',
        'text'      => 'Support your business transactions and contractual commitments
                with the help of various guarantees and non-funded facilities of
                the bank.',
      ],
    ],
  ],

  'guarantees' => [
    'category' => 'Commercial Finance',
    'cards' => [
      [
        'image'        => 'product-sm-bank-gurantee.jpg',
        'alt'          => 'Site engineer directing a road roller operator',
        'modal_img'    => 'modal-bank-guarantee.jpg',
        'modal_accent' => 'red',
        'title'        => 'Bank<br />Guarantee',
        'text'         => 'providing financial guaranty to third parties that
                      contractual or financial obligations will be fulfilled',
        'full'         => 'Enhance your business credibility and strengthen your
                        contractual commitments with Bank Guarantee facilities
                        from our banks. Such a guarantee provides assurance to
                        project owners, suppliers, and business partners that
                        contractual obligations will be fulfilled as agreed.
                        This facility helps businesses secure larger contracts,
                        build confidence with stakeholders, and participate in
                        larger commercial opportunities. It also minimizes
                        financial risk for all parties involved.',
      ],
      [
        'image'        => 'product-sm-letter-credit.jpg',
        'alt'          => 'Traders shaking hands at a port with a cargo ship behind',
        'modal_img'    => 'modal-letter-credit.jpg',
        'modal_accent' => 'green',
        'modal_title'  => 'Letter<br />of Credit<br />Facility',
        'title'        => 'Letter of<br />Credit Facility',
        'text'         => 'facilitating domestic and international trade by providing
                      secure payment arrangements between buyers and suppliers.',
        'full'         => 'Facilitate domestic and international trade with
                        confidence through the LC (Letter of Credit) Facility
                        from our bank. This solution provides secure payment
                        arrangements between buyers and suppliers, reducing
                        commercial risks while ensuring smooth business
                        transactions. It offers reassurance to both parties that
                        payment and delivery obligations will be fulfilled
                        according to agreed terms. Whether importing raw
                        materials or exporting your products, a Letter of Credit
                        helps build trust and strengthens business
                        relationships. It is an essential financing tool for
                        companies engaged in local and global trade.',
      ],
      [
        'image'        => 'product-sm-tender-bonds.jpg',
        'alt'          => 'Engineers reviewing plans at a construction site',
        'modal_img'    => 'modal-tender-bonds.jpg',
        'modal_accent' => 'red',
        'title'        => 'Tender<br />Bonds',
        'text'         => 'supporting participation in public and private sector
                      tenders by providing the required bid security',
        'full'         => 'Tender Bonds help businesses participate confidently in
                        public and private sector tenders by providing the bid
                        security required by project owners. This facility
                        demonstrates your company&rsquo;s financial credibility and
                        commitment to fulfilling the tender requirements, giving
                        clients greater confidence in your proposal. By
                        supporting your tender submissions, Inma [SME
                        Development Fund] helps position your business to
                        compete for larger projects and seize new growth
                        opportunities.',
      ],
      [
        'image'        => 'product-sm-advance-payment.jpg',
        'alt'          => 'Workers loading equipment while an owner supervises',
        'modal_img'    => 'modal-advance-payment.jpg',
        'modal_accent' => 'green',
        'modal_title'  => 'Advance<br />Payment<br />Guarantees',
        'title'        => 'Advance<br />Payment Guarantees',
        'text'         => 'providing assurance to project owners that advance payments
                      made to contractors are properly secured.',
        'full'         => 'Provide confidence to project owners while protecting
                        advance payments made under commercial contracts. The
                        Advance Payment Guarantee from our banks provides
                        assurance to your clients that advance funds will be
                        used appropriately and remain protected throughout the
                        project lifecycle. This facility helps contractors
                        secure advance payments needed to mobilize resources,
                        purchase materials, and begin project execution. It
                        strengthens trust between contractors and project owners
                        while supporting smooth project delivery. Advance
                        Payment Guarantees play an important role in
                        facilitating successful project implementation.',
      ],
    ],
  ],

  'retail' => [
    'id'    => 'retail-finance',
    'title' => 'Retail Finance',
    'stages' => [
      [
        'id'           => 'auto-finance',
        'logo'         => 'retail/masar-logo.png',
        'logo_alt'     => 'Masar — Auto Finance',
        'modifiers'    => 'products-stage--reverse products-stage--featured',
        'image'        => 'product-auto-finance.jpg',
        'alt'          => 'Salesman handing car keys to a customer at a dealership',
        'modal_img'    => 'modal-auto-finance.jpg',
        'modal_accent' => 'red',
        'modal_title'  => 'Masar<br />Auto<br />Finance',
        'modal_logo'   => 'retail/masar-logo-color.png',
        'title'        => 'Auto<br />Finance',
        'text'         => 'Financing your new &amp; used [pre-owned] vehicles, providing
                flexible financing for personal, commercial fleets, and electric
                vehicles [EVs] for companies and Individuals with easy
                installment options.',
        'full'         => 'Whether purchasing a new or pre-owned vehicle, try our Auto
                  Finance facility. This facility offers affordable financing
                  with convenient repayment options tailored to your monthly
                  income. It is suitable for individuals as well as businesses
                  looking to expand their vehicle fleet. Our financing solutions
                  make vehicle ownership more accessible and financially
                  manageable. With flexible financing options and a simple
                  application process, you can enjoy greater mobility without
                  placing unnecessary pressure on your finances. Whether for
                  personal use or business operations, our Auto Finance helps
                  you get on the road with confidence while preserving your cash
                  flow.',
      ],
      [
        'id'           => 'consumer-loans',
        'logo'         => 'retail/mazaya-logo.png',
        'logo_alt'     => 'Mazaya — Consumer Finance',
        'modifiers'    => 'products-stage--green',
        'image'        => 'product-consumer-loans.jpg',
        'alt'          => 'Couple shopping for home appliances in a showroom',
        'modal_img'    => 'modal-consumer-loans.jpg',
        'modal_accent' => 'green',
        'modal_title'  => 'Mazaya<br />Consumer<br />Loans',
        'modal_logo'   => 'retail/mazaya-logo-color.png',
        'title'        => 'Consumer<br />Loans',
        'text'         => 'Providing endless options for lifestyle financing which
                includes electronic items, furniture or any items to enhance your
                lifestyle with easy installment options.',
        'full'         => 'Our Consumer Loan facility provides flexible financing options
                  for a wide range of personal and lifestyle needs. Whether
                  you&rsquo;re purchasing household appliances, electronic items,
                  furniture, making home improvements, or addressing other
                  personal needs, we offer flexible financing with convenient
                  repayment plans. This facility also allows you to enjoy the
                  things you need today while spreading your repayments over
                  manageable tenures with easy installments. Consumer Loan
                  options are designed to help improve your quality of life
                  without placing undue strain on your finances. With simple
                  application processes and flexible terms, achieving your
                  personal goals becomes easier and more affordable.',
      ],
    ],
  ],

  'apply' => [
    [
      'title' => 'Eligibility Criteria',
      'lead'  => [
        'Applicants seeking to avail INMA services and programs must meet
                the basic eligibility requirements set by the Fund. These
                requirements may vary depending on the type of support,
                financing facility, or development program being applied for.',
        'In general, applicants should:',
      ],
      'list' => [
        'Be salaried individuals or legally registered entities in the
                  Sultanate of Oman',
        'Be a part of a small or medium enterprise or corporate sector',
        'Possess a valid business registration and relevant licenses
                  [where applicable]',
        'Demonstrate a viable business concept or operational business
                  activity',
        'Meet the financial and documentation requirements of the
                  selected program or facility',
        'Comply with SMEF policies, regulations, and evaluation
                  procedures',
      ],
      'tail' => [
        'Additional conditions and supporting documents may be required
                depending on the nature of the application and the specific INMA
                initiative or financing product.',
      ],
    ],
    [
      'title' => 'Application Process Overview',
      'lead'  => [
        'INMA aims to make the application process clear, accessible, and
                efficient for entrepreneurs and SME owners seeking support
                through its programs and services.',
        'The general application process includes:',
      ],
      'list' => [
        'Submission of the completed application form',
        'Review of required documents and supporting information',
        'Initial evaluation of the business concept or proposal',
        'Assessment based on SMEF criteria and program requirements',
        'Meetings or discussions with the applicant if required',
        'Final review and approval process',
        'Notification of application outcome and next steps',
      ],
      'tail' => [
        'Depending on the type of service or financing requested,
                applicants may be asked to provide additional information or
                attend further evaluation sessions as part of the review
                process.',
      ],
    ],
  ],

  // Modal chrome. 'crumb_root' is read by main.js to build "Products | <Category> |".
  'modal' => [
    'crumb_root' => 'Products',
    'logo_alt'   => 'SMEF Inma',
  ],
];
