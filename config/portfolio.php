<?php

return [
    'name' => env('PORTFOLIO_NAME', 'Ryan Boc'),
    'initials' => env('PORTFOLIO_INITIALS', 'RB'),
    'email' => env('PORTFOLIO_EMAIL', 'hello@ryanbrokeit.com'),
    'location' => env('PORTFOLIO_LOCATION', 'Brisbane / Toowoomba / Remote'),
    'timezone' => env('PORTFOLIO_TIMEZONE', 'AEST (UTC+10)'),
    'headline' => env('PORTFOLIO_HEADLINE', 'Senior Laravel Developer & Linux Systems Administrator'),
    'tagline' => env('PORTFOLIO_TAGLINE', 'I build, fix and run the Laravel systems your operations depend on.'),
    'subheadline' => env('PORTFOLIO_SUBHEADLINE', 'Senior Laravel Developer & Linux Systems Administrator'),
    'availability' => env('PORTFOLIO_AVAILABILITY', 'Available for remote contracts'),
    // Cal.com / Calendly / Google Calendar booking page. Leave empty to fall back to the contact form.
    'booking_url' => env('PORTFOLIO_BOOKING_URL'),
    'github' => env('PORTFOLIO_GITHUB', 'https://github.com/ryanboc'),
    'linkedin' => env('PORTFOLIO_LINKEDIN', 'https://www.linkedin.com/in/boc-the-coder/'),
    'photo' => env('PORTFOLIO_PHOTO', '/img/8053598.jpeg'),
];
