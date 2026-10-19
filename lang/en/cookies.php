<?php

return [
    'title' => 'Cookies Policy',
    'last_updated' => 'Last updated: 14 October 2026',
    'intro' => '',

    'sections' => [
        'introduction' => [
            'title' => '1. Introduction',
            'blocks' => [
                'The RE-MIND project is committed to providing a transparent, secure and user-friendly online experience. This Cookies Policy explains what cookies are, how they may be used on our website (https://remind-project.com), and how visitors can manage their preferences.',
                'The website is managed by Brainster CBC Collective DOO Skopje, on behalf of the RE-MIND project consortium.',
            ],
        ],
        'what_are' => [
            'title' => '2. What Are Cookies?',
            'blocks' => [
                'Cookies are small text files stored on your device when you visit a website. They help websites function properly, remember certain preferences and, where applicable, provide information about how visitors interact with online content.',
                'Some cookies are temporary and disappear when you close your browser, while others remain on your device for a defined period.',
            ],
        ],
        'types' => [
            'title' => '3. Types of Cookies',
            'blocks' => [
                'Depending on the services enabled on the RE-MIND website, the following categories of cookies may be used:',
                ['heading' => 'Strictly Necessary Cookies'],
                'These cookies support essential website functions, such as navigation, security and remembering privacy preferences. They do not require consent where they are strictly necessary to provide a service requested by the visitor.',
                ['heading' => 'Analytics Cookies'],
                'Analytics tools may be used to understand how visitors interact with the website, including which pages are visited and how website content is accessed. This information helps us evaluate the reach of RE-MIND\'s activities and improve the website.',
                'Where analytics cookies or similar technologies require consent, they will only be activated after the visitor has given permission.',
                ['heading' => 'Functional Cookies'],
                'Functional cookies may remember preferences, such as language selection, or support additional website features.',
                ['heading' => 'Third-Party Cookies'],
                'Some pages may contain embedded content or links to external platforms, including YouTube and social media services. These providers may use their own cookies or similar technologies, subject to their respective privacy policies.',
                'Non-essential third-party technologies requiring consent should not be activated before that consent is obtained.',
            ],
        ],
        'manage' => [
            'title' => '4. Managing Your Cookie Preferences',
            'blocks' => [
                'Visitors can manage or delete cookies through their browser settings. Most browsers allow users to block certain cookies, delete stored cookies or receive notifications when cookies are being used.',
                'Where a cookie consent tool is available on the website, visitors can also use it to accept, reject or change their preferences regarding non-essential cookies.',
                'Disabling certain cookies may affect some website features, but essential content should remain accessible.',
            ],
        ],
        'personal_data' => [
            'title' => '5. Personal Data and Privacy',
            'blocks' => [
                'Where cookies or related technologies involve the processing of personal data, such processing is carried out in accordance with applicable data protection legislation, including the General Data Protection Regulation (EU) 2016/679 (GDPR), where applicable.',
                'For further information about personal data processing, please consult our Privacy Policy.',
            ],
        ],
        'changes' => [
            'title' => '6. Changes to This Policy',
            'blocks' => [
                'This Cookies Policy may be updated to reflect changes in website functionality, technologies or applicable legal requirements.',
                'Any updates will be published on this page, together with the date of the latest revision.',
            ],
        ],
        'contact' => [
            'title' => '7. Contact',
            'blocks' => [
                'For questions about this Cookies Policy or the use of cookies on the RE-MIND website, please contact the project team through the contact information provided on the website.',
                'RE-MIND Project',
                'Project number: 101255799',
                'Website: https://remind-project.com',
            ],
        ],
    ],

    'table' => [
        'title' => 'Cookies and similar technologies used on this website',
        'intro' => 'The table below lists every cookie and browser-storage item the RE-MIND website sets or reads. The two analytics rows apply only while Google Analytics is switched on for the site, and only after you accept.',
        'columns' => ['name' => 'Name', 'provider' => 'Provider', 'purpose' => 'Purpose', 'duration' => 'Duration', 'category' => 'Category'],
        'first_party' => 'First party',
        'third_party' => 'Third party',
        'cat_necessary' => 'Strictly necessary',
        'cat_preferences' => 'Preferences',
        'cat_analytics' => 'Analytics',
        'session' => [
            'purpose' => 'Keeps your visit connected to the server, for example so that forms and the administrator login work securely.',
            'duration' => ':minutes minutes of inactivity',
        ],
        'xsrf' => [
            'purpose' => 'Protects forms such as the newsletter signup against cross-site request forgery.',
            'duration' => ':minutes minutes',
        ],
        'consent' => [
            'purpose' => 'Remembers whether you accepted or rejected analytics. Stored in your browser\'s local storage, not as a cookie, and only used when analytics is switched on.',
            'duration' => 'Until you clear your browser data',
        ],
        'ga' => [
            'provider' => 'Google Analytics (Google LLC)',
            'purpose' => 'Distinguishes visitors so that we can count visits and see which pages are read. IP addresses are anonymised.',
            'duration' => '2 years',
        ],
        'ga_id' => [
            'purpose' => 'Maintains the analytics session state.',
            'duration' => '2 years',
        ],
        'external_title' => 'External services that set no cookies of their own',
        'external' => [
            'Google Fonts (fonts.googleapis.com, fonts.gstatic.com) delivers the website typefaces and Font Awesome (cdnjs.cloudflare.com) delivers the icons. Your browser requests these files directly from the providers, which receive your IP address; they do not set cookies for this purpose.',
            'Videos on the Media Kit page are embedded from youtube-nocookie.com in privacy-enhanced mode. YouTube may store cookies or similar data on your device once you press play, subject to Google\'s privacy policy.',
            'The website does not use advertising or social-media tracking cookies, and does not store a language cookie: the language is taken from the web address.',
        ],
    ],
];
