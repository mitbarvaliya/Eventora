# Eventora

Eventora is a complete event management platform built with Laravel 12. It brings the entire lifecycle of an event into one place — from the first time a visitor discovers an event, through availability checks and booking, to the final delivery of a polished celebration. The application is designed for event teams who need a clean public-facing website and a powerful back office without maintaining two separate systems.

## What it does

Visitors can browse a catalogue of events, explore photo galleries, read stories from the blog, leave reviews, and check whether a date is free before they book. The booking flow is intentionally simple: choose an event, submit the details, and receive a confirmation page with everything needed for the day. Every booking also unlocks a private client portal where customers can review approvals, upload documents, message the planning team, approve photos, and add the event directly to their calendar in iCal, Google Calendar, or Outlook format.

Behind the scenes, the admin area gives the team full control. Events, categories, galleries, packages, sliders, testimonials, FAQs, and blog posts are all editable from a consistent interface. Bookings can be managed on a calendar, enriched with tasks, assigned to vendors, and tracked through approvals and messages. Availability blocks prevent double-booking, while analytics and exportable reports make it easy to understand how the business is performing.

## Key features

- **Public site** — event listings with detail pages, galleries, availability checker, booking flow, blog, reviews, and contact inquiries.
- **Client portal** — a per-booking space for messages, documents, approvals, photo sign-off, and calendar exports.
- **Admin dashboard** — a permission-driven back office for content, bookings, vendors, users, roles, and site settings.
- **Access control** — role and permission middleware protect every administrative action.
- **Analytics** — visit and booking insights with CSV export.
- **SEO ready** — dynamic sitemap generation and configurable SEO metadata.
- **Chat assistant** — an endpoint for answering visitor questions.

## Technology

Eventora is built on **PHP 8.2** and **Laravel 12**, using Blade templates for the interface and Vite for front-end assets. Data is stored in **MySQL**, with database-backed sessions, cache, and queues. The admin styling lives in `public/css/admin.css`, and the public interface is styled with Tailwind-inspired utility classes.

## Getting started

Clone the repository, install the PHP dependencies, and copy the example environment file:

```bash
git clone https://github.com/mitbarvaliya/Eventora.git
cd Eventora
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database named `event_management_db` and update the `DB_*` values in `.env` to match your local setup. Then migrate, seed, link storage, and start the development server:

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

The site will be available at `http://localhost:8000`. Log in with a seeded admin account to explore the dashboard. For a complete reset, the project also provides a single `composer setup` command that runs installation, key generation, migrations, seeding, and storage linking in one step.

## Testing

The project includes PHPUnit feature and unit tests. Run them with:

```bash
composer test
```

## Project structure

Application logic lives in `app/Http/Controllers`, with models in `app/Models` and shared helpers in `app/helpers.php`. Database migrations and seeders are in `database/`, routes are defined in `routes/web.php`, and the views are organized under `resources/views` into public pages, admin screens, and reusable components. Uploaded images are served through the public `storage` link.

## Security note

The real `.env` file is intentionally excluded from version control. Only `.env.example` is committed, so credentials never leave your machine. Generate a new application key and configure your own database and mail services after cloning.

## License

Eventora is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
