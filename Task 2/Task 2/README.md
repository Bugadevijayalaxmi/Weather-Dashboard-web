# RealEstateAI Listing Platform

A mini real estate listing website built with HTML, CSS, JavaScript, Core PHP and MySQL. The platform includes a responsive public listing page, property detail page, AJAX enquiry form, secure admin panel, and AI-powered description generation.

## Features

- Responsive property listing page
- Property detail page with enquiry modal
- AJAX enquiry submission and validation
- Secure admin login/logout
- Property CRUD in admin panel
- Enquiry management page
- AI property description generator using OpenAI
- Search by city and filter by property type
- Featured property badge
- Image preview before upload

## Setup Instructions

1. Place the project files in your PHP web server root (for example, `htdocs` or `www`).
2. Create a MySQL database and import `database.sql`:
   - `mysql -u root -p < database.sql`
3. Update database credentials in `config.php`:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
4. Create the `uploads` folder if it does not exist and make sure it is writable by your web server.

## Default Admin Credentials

- Username: `admin`
- Password: `password123`

## AI API Setup

1. Sign up for OpenAI and create an API key.
2. Open `config.php` and set `OPENAI_API_KEY` to your API key:
   - `define('OPENAI_API_KEY', 'YOUR_OPENAI_API_KEY_HERE');`
3. The AI integration is used in the admin property form to generate a professional property description from the title, type, and city.

## Admin Pages

- Login: `admin/login.php`
- Dashboard: `admin/dashboard.php`
- Property management: `admin/properties.php`
- Add property: `admin/add_property.php`
- Edit property: `admin/edit_property.php?id={id}`
- Enquiries: `admin/enquiries.php`

## Notes

- Image uploads are stored in the `uploads/` folder.
- The enquiry form submits using AJAX to `enquiry_submit.php`.
- AI description generation uses `ai_generate.php` and requires the OpenAI key.

## Troubleshooting

- If the site cannot connect to the database, verify `config.php` settings and MySQL credentials.
- If AI generation fails, check that `OPENAI_API_KEY` is configured and valid.
