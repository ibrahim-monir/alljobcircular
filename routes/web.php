<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobSeekerDirectoryController;
use App\Http\Controllers\HiringInvitationController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminCompanyController;
use App\Http\Controllers\AdminJobController;
use App\Http\Controllers\JobUpdateController;
use App\Http\Controllers\JobAlertController;
use App\Http\Controllers\JobReportController;
use App\Http\Controllers\AdminJobReportController;
use App\Http\Controllers\AdminBackupController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\MyCompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\AdminCatalogController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\AdminNewsletterController;
use App\Http\Controllers\AdminAdvertisementController;
use App\Http\Controllers\AdminSiteSettingController;
use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminAnalyticsController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\VerifyEmailController;

Route::get('/', [JobController::class, 'home'])->name('home');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/archive', [\App\Http\Controllers\JobArchiveController::class, 'index'])->name('jobs.archive');
Route::get('/jobs/suggestions', [JobController::class, 'suggestions'])->middleware('throttle:120,1')->name('jobs.suggestions');
Route::get('/jobs/{job:slug}', [JobController::class, 'show'])->where('job', '(?!create$)[^/]+')->name('jobs.show');
Route::get('/jobs/{job:slug}/circular', [JobController::class, 'circular'])->name('jobs.circular');
Route::match(['get', 'post'], '/job-alerts/{jobAlert}/unsubscribe', [JobAlertController::class, 'unsubscribe'])
    ->middleware(['signed', 'throttle:10,1'])
    ->name('job-alerts.unsubscribe');
Route::view('/job-alerts/unsubscribed', 'job-alerts.unsubscribed')->name('job-alerts.unsubscribed');
Route::get('/language/{locale}', LocaleController::class)->name('language');
Route::get('/updates', [JobUpdateController::class, 'index'])->name('updates.index');
Route::get('/job-updates/{update}/file', [JobUpdateController::class, 'file'])->name('job-updates.file');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::get('/companies/{user}', [CompanyController::class, 'show'])->name('companies.show');
Route::get('/company-logos/{company}', [MyCompanyController::class, 'logo'])->name('company-logos.show');
Route::get('/companies/{user}/logo', [ProfileController::class, 'companyLogo'])->name('companies.logo');
Route::get('/job-seekers', [JobSeekerDirectoryController::class, 'index'])->name('job-seekers.index');
Route::get('/job-seekers/{candidate}', [JobSeekerDirectoryController::class, 'show'])->name('job-seekers.show');
Route::get('/job-seekers/{candidate}/photo', [JobSeekerDirectoryController::class, 'photo'])->name('job-seekers.photo');
Route::get('/advertisements/{advertisement}/image', [AdminAdvertisementController::class, 'image'])->name('advertisements.image');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/about', fn () => view('pages.about'))->name('about');
Route::get('/contact', fn () => view('pages.contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.submit');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:5,1')->name('newsletter.subscribe');
Route::view('/newsletter/subscription-pending', 'newsletter.pending')->name('newsletter.pending');
Route::get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');
Route::view('/newsletter/confirmed', 'newsletter.confirmed')->name('newsletter.confirmed');
Route::get('/newsletter/unsubscribe/{subscriber}', [NewsletterController::class, 'unsubscribePrompt'])
    ->middleware('signed')
    ->name('newsletter.unsubscribe.prompt');
Route::post('/newsletter/unsubscribe/{subscriber}', [NewsletterController::class, 'unsubscribe'])
    ->middleware('signed')
    ->name('newsletter.unsubscribe');
Route::view('/newsletter/unsubscribed', 'newsletter.unsubscribed')->name('newsletter.unsubscribed');
Route::get('/privacy-policy', fn () => view('pages.privacy'))->name('privacy');
Route::get('/terms', fn () => view('pages.terms'))->name('terms');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:5,1')->name('password.update');
});
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/email/verify', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active', 'verified', 'admin.audit'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile-photo/{user}', [ProfileController::class, 'profilePhoto'])->name('profile.photo');
    Route::get('/jobs/create', [JobController::class, 'create'])->middleware('role:employer,admin')->name('jobs.create');
    Route::middleware('role:employer,admin')->prefix('my-companies')->name('my-companies.')->group(function () {
        Route::get('/', [MyCompanyController::class, 'index'])->name('index');
        Route::get('/create', [MyCompanyController::class, 'create'])->name('create');
        Route::post('/', [MyCompanyController::class, 'store'])->name('store');
        Route::get('/{company}/edit', [MyCompanyController::class, 'edit'])->name('edit');
        Route::put('/{company}', [MyCompanyController::class, 'update'])->name('update');
        Route::get('/{company}/verify', [MyCompanyController::class, 'verify'])->name('verify');
        Route::post('/{company}/verify/send', [MyCompanyController::class, 'sendOtp'])->middleware('throttle:5,10')->name('send-otp');
        Route::post('/{company}/verify', [MyCompanyController::class, 'checkOtp'])->middleware('throttle:10,1')->name('check-otp');
        Route::post('/{company}/mark-verified', [MyCompanyController::class, 'markVerified'])->name('mark-verified');
    });
    Route::post('/job-seekers/{candidate}/invite', [HiringInvitationController::class, 'store'])->middleware(['role:employer', 'throttle:10,1'])->name('job-seekers.invite');
    Route::post('/job-seekers/{candidate}/shortlist', [JobSeekerDirectoryController::class, 'toggleShortlist'])->middleware(['role:employer', 'throttle:60,1'])->name('job-seekers.shortlist');
    Route::patch('/hiring-invitations/{invitation}/respond', [HiringInvitationController::class, 'respond'])->middleware('role:job_seeker')->name('hiring-invitations.respond');
    Route::post('/jobs', [JobController::class, 'store'])->middleware('role:employer,admin')->name('jobs.store');
    Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])->middleware('role:employer,admin')->name('jobs.edit');
    Route::put('/jobs/{job}', [JobController::class, 'update'])->middleware('role:employer,admin')->name('jobs.update');
    Route::delete('/jobs/{job}', [JobController::class, 'destroy'])->middleware('role:employer,admin')->name('jobs.destroy');
    Route::post('/jobs/{job}/renew', [JobController::class, 'renew'])->middleware('role:employer,admin')->name('jobs.renew');
    Route::get('/jobs/import', [\App\Http\Controllers\JobCsvImportController::class, 'create'])->middleware('role:employer,admin')->name('jobs.import.create');
    Route::get('/jobs/import/template', [\App\Http\Controllers\JobCsvImportController::class, 'template'])->middleware('role:employer,admin')->name('jobs.import.template');
    Route::post('/jobs/import', [\App\Http\Controllers\JobCsvImportController::class, 'store'])->middleware('role:employer,admin')->name('jobs.import');
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->middleware(['role:job_seeker', 'throttle:10,1'])->name('jobs.apply');
    Route::post('/jobs/{job}/save', [ApplicationController::class, 'save'])->middleware(['role:job_seeker', 'throttle:20,1'])->name('jobs.save');
    Route::delete('/jobs/{job}/save', [ApplicationController::class, 'unsave'])->middleware('role:job_seeker')->name('jobs.unsave');
    Route::post('/job-alerts', [JobAlertController::class, 'store'])->middleware(['role:job_seeker', 'throttle:10,1'])->name('job-alerts.store');
    Route::delete('/job-alerts/{jobAlert}', [JobAlertController::class, 'destroy'])->middleware('role:job_seeker')->name('job-alerts.destroy');
    Route::post('/jobs/{job}/report', [JobReportController::class, 'store'])->middleware(['role:job_seeker', 'throttle:5,1'])->name('jobs.report');
    Route::get('/my-cv/{user}', [ApplicationController::class, 'downloadCv'])->middleware('role:employer,admin')->name('cv.download');
    Route::post('/profile/cv', [ApplicationController::class, 'uploadCv'])->middleware('role:job_seeker')->name('cv.upload');
    Route::get('/profile/cv/preview', [ApplicationController::class, 'previewGeneratedCv'])->middleware('role:job_seeker')->name('cv.preview');
    Route::get('/profile/cv/download', [ApplicationController::class, 'downloadGeneratedCv'])->middleware('role:job_seeker')->name('cv.generated-download');
    Route::post('/admin/jobs/{job}/approve', [DashboardController::class, 'approve'])->middleware('role:admin')->name('admin.jobs.approve');
    Route::post('/admin/jobs/{job}/reject', [DashboardController::class, 'reject'])->middleware('role:admin')->name('admin.jobs.reject');
    Route::post('/admin/jobs/bulk-action', [DashboardController::class, 'bulkJobAction'])->middleware('role:admin')->name('admin.jobs.bulk-action');
    Route::get('/admin/jobs', [AdminJobController::class, 'index'])->middleware('role:admin')->name('admin.jobs.index');
    Route::get('/admin/job-reports', [AdminJobReportController::class, 'index'])->middleware('role:admin')->name('admin.job-reports.index');
    Route::patch('/admin/job-reports/{report}', [AdminJobReportController::class, 'update'])->middleware('role:admin')->name('admin.job-reports.update');
    Route::get('/admin/backups', [AdminBackupController::class, 'index'])->middleware('role:admin')->name('admin.backups.index');
    Route::post('/admin/backups', [AdminBackupController::class, 'store'])->middleware('role:admin')->name('admin.backups.store');
    Route::get('/admin/backups/{backup}/download', [AdminBackupController::class, 'download'])->middleware('role:admin')->name('admin.backups.download');
    Route::post('/admin/backups/{backup}/restore', [AdminBackupController::class, 'restore'])->middleware('role:admin')->name('admin.backups.restore');
    Route::get('/admin/users', [AdminUserController::class, 'index'])->middleware('role:admin')->name('admin.users.index');
    Route::post('/jobs/{job}/updates', [JobUpdateController::class, 'store'])->middleware('role:admin')->name('job-updates.store');
    Route::delete('/job-updates/{update}', [JobUpdateController::class, 'destroy'])->middleware('role:admin')->name('job-updates.destroy');
    Route::get('/admin/companies', [AdminCompanyController::class, 'index'])->middleware('role:admin')->name('admin.companies.index');
    Route::patch('/admin/users/{user}/status', [AdminUserController::class, 'updateStatus'])->middleware('role:admin')->name('admin.users.status');
    Route::get('/admin/catalog', [AdminCatalogController::class, 'index'])->middleware('role:admin')->name('admin.catalog.index');
    Route::post('/admin/catalog/categories', [AdminCatalogController::class, 'storeCategory'])->middleware('role:admin')->name('admin.catalog.categories.store');
    Route::delete('/admin/catalog/categories/{category}', [AdminCatalogController::class, 'deleteCategory'])->middleware('role:admin')->name('admin.catalog.categories.destroy');
    Route::post('/admin/catalog/locations', [AdminCatalogController::class, 'storeLocation'])->middleware('role:admin')->name('admin.catalog.locations.store');
    Route::delete('/admin/catalog/locations/{location}', [AdminCatalogController::class, 'deleteLocation'])->middleware('role:admin')->name('admin.catalog.locations.destroy');
    Route::get('/admin/articles', [AdminArticleController::class, 'index'])->middleware('role:admin')->name('admin.articles.index');
    Route::get('/admin/articles/create', [AdminArticleController::class, 'create'])->middleware('role:admin')->name('admin.articles.create');
    Route::post('/admin/articles', [AdminArticleController::class, 'store'])->middleware('role:admin')->name('admin.articles.store');
    Route::get('/admin/articles/{article}/edit', [AdminArticleController::class, 'edit'])->middleware('role:admin')->name('admin.articles.edit');
    Route::put('/admin/articles/{article}', [AdminArticleController::class, 'update'])->middleware('role:admin')->name('admin.articles.update');
    Route::delete('/admin/articles/{article}', [AdminArticleController::class, 'destroy'])->middleware('role:admin')->name('admin.articles.destroy');
    Route::get('/admin/newsletter', [AdminNewsletterController::class, 'index'])->middleware('role:admin')->name('admin.newsletter.index');
    Route::post('/admin/newsletter/send', [AdminNewsletterController::class, 'send'])->middleware('role:admin')->name('admin.newsletter.send');
    Route::get('/admin/advertisements', [AdminAdvertisementController::class, 'index'])->middleware('role:admin')->name('admin.advertisements.index');
    Route::get('/admin/advertisements/create', [AdminAdvertisementController::class, 'create'])->middleware('role:admin')->name('admin.advertisements.create');
    Route::post('/admin/advertisements', [AdminAdvertisementController::class, 'store'])->middleware('role:admin')->name('admin.advertisements.store');
    Route::get('/admin/advertisements/{advertisement}/edit', [AdminAdvertisementController::class, 'edit'])->middleware('role:admin')->name('admin.advertisements.edit');
    Route::put('/admin/advertisements/{advertisement}', [AdminAdvertisementController::class, 'update'])->middleware('role:admin')->name('admin.advertisements.update');
    Route::delete('/admin/advertisements/{advertisement}', [AdminAdvertisementController::class, 'destroy'])->middleware('role:admin')->name('admin.advertisements.destroy');
    Route::get('/admin/site-settings', [AdminSiteSettingController::class, 'edit'])->middleware('role:admin')->name('admin.site-settings.edit');
    Route::put('/admin/site-settings', [AdminSiteSettingController::class, 'update'])->middleware('role:admin')->name('admin.site-settings.update');
    Route::get('/admin/audit-logs', [AdminAuditLogController::class, 'index'])->middleware('role:admin')->name('admin.audit-logs.index');
    Route::get('/admin/analytics', [AdminAnalyticsController::class, 'index'])->middleware('role:admin')->name('admin.analytics.index');
    Route::get('/admin/messages', [AdminContactController::class, 'index'])->middleware('role:admin')->name('admin.messages.index');
    Route::patch('/admin/messages/{message}/read', [AdminContactController::class, 'markRead'])->middleware('role:admin')->name('admin.messages.read');
    Route::patch('/applications/{application}/status', [DashboardController::class, 'applicationStatus'])->middleware('role:employer,admin')->name('applications.status');
});