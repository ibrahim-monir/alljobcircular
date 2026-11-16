# All Job Circular

Laravel 11 job portal MVP for Bangladesh, with employer, job-seeker, and admin workflows.

## Requirements

- PHP 8.2+
- Composer 2+
- MySQL 8+ (or a Laravel-supported database)
- Node.js is not required for the current Tailwind CDN-based UI

## Local installation

1. Install PHP dependencies: `composer install`
2. Copy `.env.example` to `.env` and set the database connection.
3. Create the configured database (the example uses `all_job_circular`).
4. Generate the application key: `php artisan key:generate`
5. Apply schema and demo data: `php artisan migrate --seed`
6. Start the development server: `php artisan serve`
7. Open `http://127.0.0.1:8000`.

The local example uses file sessions/cache and a synchronous queue, so no extra Laravel infrastructure tables or workers are needed for local use.

## Demo accounts

The database seeder creates:

- Admin: `admin@alljobcircular.com`
- Employer: `employer@alljobcircular.com`
- Job seeker: `jobseeker@alljobcircular.com`

The demo password is `Password123!`. Change these credentials or remove the demo accounts before deployment.

## Implemented

- Role-checked registration, login, logout, email verification, password reset, login/registration throttling, and account activation controls.
- Admin dashboard with user/job/application metrics, job moderation, recent registrations, and contact inbox.
- Employer profile, company logo and description, job creation/edit/deletion, salary ranges, applicant review, status updates, and authorized CV downloads.
- Job-seeker profile, education/experience/skills, private CV and profile-photo uploads, applications, and saved jobs.
- Public job listings and details, dynamic company directory/profile, search filters for category/location/type/experience/education/salary/date/deadline, sorting, and pagination.
- Published/active deadline checks; editing an employer's job sends it back for approval.
- Contact form with admin message management; About, Privacy Policy, and Terms pages.
- Admin-managed job categories and locations, protected against deletion while referenced by job posts.
- Admin-managed article drafts and scheduled/published career articles with public listing, detail pages, and sitemap entries.
- Newsletter opt-in with confirmation email, consent tracking, admin subscriber list and broadcast, and signed unsubscribe confirmation.
- Admin-managed sponsored image banners with safe HTTP/HTTPS destinations, timed placements, and public display on the home and jobs pages.
- Admin-editable homepage hero copy and featured/latest job section headings in English and Bangla.
- Admin-only activity audit trail for authenticated admin mutations and a 14-day user/job/application activity dashboard.
- Application submission emails to employers and candidates, plus candidate email updates when application status changes.
- Canonical/Open Graph metadata, JobPosting structured data, `sitemap.xml`, and `robots.txt`.
- Responsive Blade UI with English/Bangla locale selection, translated validation feedback, dates, and email templates.
- Focused feature tests: `php artisan test`.

## Known gaps — not production-ready

The attached product brief is broader than the implemented MVP. These features are **not implemented** and must not be presented as available:

- SSLCommerz, bKash, or Nagad payments; job packages, subscriptions, featured-job purchases, and payment history.
- Advertisement impression/click analytics are not implemented; dashboard analytics are limited to aggregate registrations, job posts, and applications.
- User-authored job, company, article, and newsletter content remains in the language supplied by its author; only interface copy is translated.
- Newsletter and account emails use Laravel mail; configure and verify a production SMTP provider before sending real mail. The local example logs email instead of delivering it.
- The codebase currently targets Laravel 11; compatibility with and upgrade to the latest stable Laravel release has not been assessed.
- External payment providers require merchant credentials, sandbox accounts, and verified server-to-server callbacks. No payment should be collected through this application until those integrations are implemented and tested.
- The Privacy Policy and Terms are starter text; obtain jurisdiction-specific legal review and complete them for actual deployment practices.

Before production, configure HTTPS, real SMTP, production storage/database, backups, monitoring, abuse moderation, and `APP_DEBUG=false`. Review access policies, legal requirements, and operational procedures before opening registration.

## Security notes

- CVs and profile photos are stored on Laravel's private local disk. CV downloads require admin access or an application relationship with the employer.
- Employer logos are served through a constrained route and validated as image uploads.
- Public job pages only show published jobs whose deadlines have not passed.
- Never deploy with demo credentials or the local `.env` configuration.
