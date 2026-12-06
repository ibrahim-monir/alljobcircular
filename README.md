# All Job Circular

Laravel 11 job portal MVP for Bangladesh, with employer, job-seeker, and admin workflows.

## Requirements

- PHP 8.2+
- Composer 2+
- MySQL 8+ (or a Laravel-supported database)
- PHP ZIP extension for full-site backups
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
- Scheduled job publication (Asia/Dhaka), automatic deadline expiry, an expired-jobs archive with stable public detail URLs, seven-day "Expiring Soon" labels, and 30-day renewal.
- Employer and applicant deadline reminder emails sent three days before closing; the scheduler records sent reminders to prevent repeats.
- Admin-managed featured, urgent, and verified-job badges, bulk flag editing, and duplicate detection for same-employer jobs with matching normalized title/location in the previous 30 days.
- Employer/admin CSV import for up to 100 jobs per upload. Download the template from the import screen; employer uploads enter the approval queue.
- Candidate job alerts from saved keyword/category/location searches, with immediate email when a matching job is published.
- Contact form with admin message management; About, Privacy Policy, and Terms pages.
- Admin-managed job categories and locations, protected against deletion while referenced by job posts.
- Category subcategories and dependent Bangladesh division, district, and upazila choices for job posts. The location seed data is derived from [nuhil/bangladesh-geocode](https://github.com/nuhil/bangladesh-geocode), which attributes BBS COD-AB data to UN OCHA HDX under CC BY-IGO and is distributed under MIT. Existing installations should run `php artisan db:seed --class=BangladeshLocationSeeder` after migrating.
- Admin-managed article drafts and scheduled/published career articles with public listing, detail pages, and sitemap entries.
- Newsletter opt-in with confirmation email, consent tracking, admin subscriber list and broadcast, and signed unsubscribe confirmation.
- Admin-managed sponsored image banners with safe HTTP/HTTPS destinations, timed placements, and public display on the home and jobs pages.
- Admin-editable homepage hero copy and featured/latest job section headings in English and Bangla.
- Admin-only activity audit trail for authenticated admin mutations and a 14-day user/job/application activity dashboard.
- Admin-only full backups of the database and local/public uploads, with private downloads and restore confirmation. Restores first create a safety backup.
- Application submission emails to employers and candidates, plus candidate email updates when application status changes.
- Canonical/Open Graph metadata, JobPosting structured data, `sitemap.xml`, and `robots.txt`.
- Responsive Blade UI with English/Bangla locale selection, translated validation feedback, dates, and email templates.
- Focused feature tests: `php artisan test`.

## Known gaps — not production-ready

The attached product brief is broader than the implemented MVP. These features are **not implemented** and must not be presented as available:

- Payment-based premium listings are deferred. No SSLCommerz, bKash, Stripe, or other payment gateway is integrated, and no premium listing is activated through checkout.
- Advertisement impression/click analytics are not implemented; dashboard analytics are limited to aggregate registrations, job posts, and applications.
- User-authored job, company, article, and newsletter content remains in the language supplied by its author; only interface copy is translated.
- Newsletter and account emails use Laravel mail; configure and verify a production SMTP provider before sending real mail. The local example logs email instead of delivering it.
- The codebase currently targets Laravel 11; compatibility with and upgrade to the latest stable Laravel release has not been assessed.
- External payment providers require merchant credentials, sandbox accounts, pricing rules, and verified server-to-server callbacks. No payment should be collected through this application until an integration is implemented and tested.
- The Privacy Policy and Terms are starter text; obtain jurisdiction-specific legal review and complete them for actual deployment practices.

Before production, configure HTTPS, real SMTP, production storage/database, off-site backup copies and retention, monitoring, abuse moderation, and `APP_DEBUG=false`. Manual backups are available in the admin dashboard; MySQL deployments need `mysqldump` and `mysql` executables available on `PATH` or configured with `BACKUP_MYSQL_DUMP_BINARY` and `BACKUP_MYSQL_CLIENT_BINARY`. Review access policies, legal requirements, and operational procedures before opening registration.

## Job lifecycle scheduler

The scheduler runs due publication, expiry, and deadline-reminder tasks in the configured `Asia/Dhaka` timezone. For local development, run `php artisan schedule:work`. Production must invoke `php artisan schedule:run` every minute (on Windows, configure this as a recurring Task Scheduler task). Scheduled publishing, expiry, and reminder email delivery require the scheduler to be running.

CSV uploads accept the downloadable template's `title`, `category`, `subcategory`, `job_type`, `location`, `district`, `upazila`, `deadline`, `description`, `requirements`, `salary`, `salary_min`, `salary_max`, `vacancies`, `education`, and `experience` columns. Choose a verified company in the import form; each row is validated and invalid rows are reported without blocking valid rows.

## Security notes

- CVs and profile photos are stored on Laravel's private local disk. CV downloads require admin access or an application relationship with the employer.
- Employer logos are served through a constrained route and validated as image uploads.
- Full-site backups are private admin-only files under the local storage disk. Keep off-site copies, restrict server access, and test restore procedures before production use.
- Active listings only show published jobs that are open and not scheduled for the future. Expired listings remain accessible at their original URLs and appear in the public archive and sitemap, but application controls are closed.
- Never deploy with demo credentials or the local `.env` configuration.
