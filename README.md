# EcoCycle Solutions

EcoCycle Solutions is a PHP/MySQL portfolio project for a community-focused environmental platform. It combines a polished public website with practical demo workflows for pollution reporting, volunteer registration, recycling education, donations, and admin review pages.

## Features

- Responsive landing page for an environmental organization
- Pollution report form with image upload validation
- Volunteer profile submission with safe generated upload filenames
- Recycling and sustainability service pages
- Demo donation pledge flow that does not charge or store real payment data
- Admin login and dashboard pages for reviewing platform data
- Bootstrap-based UI with local vendor assets included

## Tech Stack

- PHP
- MySQL
- Bootstrap
- JavaScript
- HTML/CSS

## Local Setup

1. Place the project in your XAMPP `htdocs` folder.
2. Create a MySQL database named `seeu-hack`.
3. Import or recreate the required tables used by the demo pages: `volunteer`, `reports`, `bottle`, and other dashboard tables used by your local build.
4. Copy `config.example.php` to `config.php` if you need to customize database credentials.
5. Open the site from XAMPP, for example:

```text
http://localhost/SEEuHACK/ECOCYCLE/SEEUHACK/index.php
```

## Environment Variables

`config.php` supports these optional environment variables:

```text
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=seeu-hack
```

## Demo Notes

- The donation form is intentionally demo-only. It validates fields but does not process or store real card details.
- Uploaded files are written to the `uploads/` directory during local testing.
- Admin credentials are simple demo credentials in `AdminSignup.php`; replace them before any real deployment.
- This project is suitable for a portfolio/demo presentation. Production deployment would need stronger authentication, CSRF protection, database migrations, rate limiting, and real hosting configuration.

## License & Credits

This project was built as a student/portfolio environmental web platform and uses Bootstrap-based template assets. Keep third-party template/vendor license notices where required.
