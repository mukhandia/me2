<?php

use App\Http\Controllers\Auth\ChurchRegistrationController;
use App\Http\Controllers\Auth\PortalLoginController;
use App\Http\Controllers\Auth\SponsorRegistrationController;
use App\Http\Controllers\Comic\AssessmentIntroController;
use App\Http\Controllers\Payments\PaymentWebhookController;
use App\Http\Controllers\Portal\Admin\AdminAjaxResourceController;
use App\Http\Controllers\Portal\Admin\AdminOptionsController;
use App\Http\Controllers\Portal\Admin\ChildProgressController;
use App\Http\Controllers\Portal\Admin\EducationSupportController;
use App\Http\Controllers\Portal\AdminChildController;
use App\Http\Controllers\Portal\AdminDashboardController;
use App\Http\Controllers\Portal\AdminDonationController;
use App\Http\Controllers\Portal\AdminNewsPostController;
use App\Http\Controllers\Portal\AdminReportController;
use App\Http\Controllers\Portal\AdminVolunteerController;
use App\Http\Controllers\Portal\BeneficiaryPortalController;
use App\Http\Controllers\Portal\ChildPhotoDownloadController;
use App\Http\Controllers\Portal\ChurchPortalController;
use App\Http\Controllers\Portal\DocumentDownloadController;
use App\Http\Controllers\Portal\DonorDashboardController;
use App\Http\Controllers\Portal\Intake\IntakeController;
use App\Http\Controllers\Portal\Matching\MatchingController;
use App\Http\Controllers\Portal\RoleHomeController;
use App\Http\Controllers\Portal\SponsorContributionController;
use App\Http\Controllers\Portal\SponsorDashboardController;
use App\Http\Controllers\Portal\SponsorMessageController;
use App\Http\Controllers\Portal\SponsorNotificationController;
use App\Http\Controllers\Portal\SponsorProfileController;
use App\Http\Controllers\Portal\SponsorReportController;
use App\Http\Controllers\Portal\SponsorUpdatesController;
use App\Http\Controllers\Site\BeneficiaryProfileController;
use App\Http\Controllers\Site\ContactMessageController;
use App\Http\Controllers\Site\DonationCheckoutController;
use App\Http\Controllers\Site\NewsletterSubscriptionController;
use App\Http\Controllers\SiteController;
use App\Search\Http\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/search', SearchController::class)->name('search');
Route::get('/who-we-are', [SiteController::class, 'whoWeAre'])->name('who-we-are');
Route::get('/pillars', [SiteController::class, 'pillarsIndex'])->name('pillars.index');
Route::get('/pillars/education', [SiteController::class, 'pillarsEducation'])->name('pillars.education');
Route::get('/pillars/entrepreneurship', [SiteController::class, 'pillarsEntrepreneurship'])->name('pillars.entrepreneurship');
Route::get('/pillars/church-communication', [SiteController::class, 'pillarsChurchCommunication'])->name('pillars.church-communication');
Route::get('/comic', [SiteController::class, 'comicHome'])->name('comic.home');
Route::get('/comic/theology', [SiteController::class, 'comicTheology'])->name('comic.theology');
Route::get('/comic/literacy', [SiteController::class, 'comicLiteracy'])->name('comic.literacy');
Route::get('/comic/assess', [AssessmentIntroController::class, 'show'])->name('comic.assess');
Route::get('/sponsorship', [SiteController::class, 'sponsorship'])->name('sponsorship');
Route::get('/sponsorship/children', [BeneficiaryProfileController::class, 'index'])->name('sponsorship.children');
Route::get('/sponsorship/children/{slug}', [BeneficiaryProfileController::class, 'show'])->name('sponsorship.children.show');
Route::post('/sponsorship/children/{slug}/apply', [BeneficiaryProfileController::class, 'apply'])->name('sponsorship.children.apply');
Route::get('/volunteer', [SiteController::class, 'volunteer'])->name('volunteer');
Route::get('/partner', [SiteController::class, 'partner'])->name('partner');
Route::get('/give', [SiteController::class, 'give'])->name('give');
Route::post('/give', [DonationCheckoutController::class, 'store'])->name('give.store');
Route::get('/give/pending/{donation}', [DonationCheckoutController::class, 'pending'])->name('give.pending');
Route::get('/give/success/{donation}', [DonationCheckoutController::class, 'success'])->name('give.success');
Route::get('/give/status/{donation}', [DonationCheckoutController::class, 'status'])->name('give.status');
Route::get('/give/receipt/{donation}', [DonationCheckoutController::class, 'receipt'])->name('give.receipt');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::post('/newsletter', [NewsletterSubscriptionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.store');
Route::get('/news', [SiteController::class, 'news'])->name('news');

Route::post('/payments/mpesa/callback', [PaymentWebhookController::class, 'mpesa'])
    ->name('payments.mpesa.callback');
Route::post('/payments/stripe/webhook', [PaymentWebhookController::class, 'stripe'])
    ->name('payments.stripe.webhook');
Route::get('/payments/fake/confirm/{donation}', [PaymentWebhookController::class, 'fakeConfirm'])
    ->name('payments.fake.confirm');

Route::middleware('guest')->group(function () {
    Route::get('/signin', [PortalLoginController::class, 'create'])->name('login');
    Route::post('/signin', [PortalLoginController::class, 'store'])->name('login.store');
    Route::get('/register/sponsor', [SponsorRegistrationController::class, 'create'])->name('register.sponsor');
    Route::post('/register/sponsor', [SponsorRegistrationController::class, 'store'])->name('register.sponsor.store');
    Route::get('/register/church', [ChurchRegistrationController::class, 'create'])->name('register.church');
    Route::post('/register/church', [ChurchRegistrationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('register.church.store');
    Route::get('/password/set/{token}', [SponsorRegistrationController::class, 'showSetPassword'])->name('password.set');
    Route::post('/password/set', [SponsorRegistrationController::class, 'storeSetPassword'])->name('password.set.store');
});

Route::post('/logout', [PortalLoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth.private'])->group(function () {
    Route::get('/portal/documents/{document}', DocumentDownloadController::class)
        ->name('portal.documents.download');
    Route::get('/portal/child-photos/{childPhoto}', ChildPhotoDownloadController::class)
        ->name('portal.child-photos.show');
});

Route::middleware(['auth.private', 'role:sponsor'])->prefix('portal/sponsor')->group(function () {
    Route::get('/', SponsorDashboardController::class)->name('portal.sponsor');
    Route::get('/child', [SponsorProfileController::class, 'child'])->name('portal.sponsor.child');
    Route::get('/updates', SponsorUpdatesController::class)->name('portal.sponsor.updates');
    Route::get('/messages', [SponsorMessageController::class, 'index'])->name('portal.sponsor.messages');
    Route::post('/messages', [SponsorMessageController::class, 'store'])->name('portal.sponsor.messages.store');
    Route::post('/messages/{communication}/read', [SponsorMessageController::class, 'markRead'])->name('portal.sponsor.messages.read');
    Route::get('/donations', [SponsorProfileController::class, 'donations'])->name('portal.sponsor.donations');
    Route::get('/contribute', [SponsorContributionController::class, 'create'])->name('portal.sponsor.contribute');
    Route::post('/contribute', [SponsorContributionController::class, 'store'])->name('portal.sponsor.contribute.store');
    Route::get('/report', [SponsorReportController::class, 'index'])->name('portal.sponsor.report');
    Route::get('/sponsorships/{sponsorship}/report', [SponsorReportController::class, 'download'])
        ->name('portal.sponsor.sponsorships.report');
    Route::get('/notifications', [SponsorNotificationController::class, 'index'])->name('portal.sponsor.notifications');
    Route::post('/notifications/{id}/read', [SponsorNotificationController::class, 'markRead'])->name('portal.sponsor.notifications.read');
    Route::get('/settings', [SponsorProfileController::class, 'edit'])->name('portal.sponsor.settings');
    Route::put('/settings', [SponsorProfileController::class, 'update'])->name('portal.sponsor.settings.update');
});

Route::middleware(['auth.private', 'role:donor'])->prefix('portal/donor')->group(function () {
    Route::get('/', DonorDashboardController::class)->name('portal.donor');
});

Route::middleware(['auth.private', 'role:beneficiary'])->prefix('portal/beneficiary')->group(function () {
    Route::get('/', [BeneficiaryPortalController::class, 'home'])->name('portal.beneficiary');
    Route::put('/profile', [BeneficiaryPortalController::class, 'updateProfile'])->name('portal.beneficiary.profile.update');
    Route::post('/documents', [BeneficiaryPortalController::class, 'uploadDocument'])->name('portal.beneficiary.documents.store');
    Route::get('/applications', [BeneficiaryPortalController::class, 'applications'])->name('portal.beneficiary.applications');
    Route::post('/applications', [BeneficiaryPortalController::class, 'storeApplication'])->name('portal.beneficiary.applications.store');
    Route::get('/notifications', [BeneficiaryPortalController::class, 'notifications'])->name('portal.beneficiary.notifications');
    Route::post('/notifications/{id}/read', [BeneficiaryPortalController::class, 'markNotificationRead'])->name('portal.beneficiary.notifications.read');
});

Route::middleware(['auth.private', 'role:youth_participant'])->prefix('portal/youth')->group(function () {
    Route::get('/', [RoleHomeController::class, 'youth'])->name('portal.youth');
});

Route::middleware(['auth.private', 'role:church'])->prefix('portal/church')->group(function () {
    Route::get('/', [ChurchPortalController::class, 'home'])->name('portal.church');
    // Canonical Church Dashboard hub alias (same landing page as portal.church).
    Route::get('/dashboard', fn () => redirect()->route('portal.church'))->name('portal.church.dashboard');
    Route::get('/profile', [ChurchPortalController::class, 'profile'])->name('portal.church.profile');
    Route::get('/profile/edit', [ChurchPortalController::class, 'edit'])->name('portal.church.profile.edit');
    Route::put('/profile', [ChurchPortalController::class, 'update'])->name('portal.church.profile.update');
});

Route::middleware(['auth.private', 'role:partner_organization'])->prefix('portal/partner')->group(function () {
    Route::get('/', [RoleHomeController::class, 'partner'])->name('portal.partner');
});

Route::middleware(['auth.private', 'role:admin,case_worker'])->prefix('portal/admin')->group(function () {
    Route::get('/education', [EducationSupportController::class, 'index'])->name('portal.admin.education');
    Route::post('/education', [EducationSupportController::class, 'store'])->name('portal.admin.education.store');
    Route::put('/education/{educationSupport}', [EducationSupportController::class, 'update'])->name('portal.admin.education.update');
    Route::post('/education/evaluations', [EducationSupportController::class, 'storeEvaluation'])->name('portal.admin.education.evaluations.store');
    Route::put('/education/evaluations/{termlyEvaluation}', [EducationSupportController::class, 'updateEvaluation'])->name('portal.admin.education.evaluations.update');
    Route::get('/education/evaluations/{termlyEvaluation}', [EducationSupportController::class, 'showEvaluation'])->name('portal.admin.education.evaluations.show');
    Route::post('/education/photos', [ChildProgressController::class, 'storePhoto'])->name('portal.admin.education.photos.store');
    Route::post('/education/updates', [ChildProgressController::class, 'storeUpdate'])->name('portal.admin.education.updates.store');

    Route::get('/intake', [IntakeController::class, 'index'])->name('portal.admin.intake');
    Route::post('/intake', [IntakeController::class, 'store'])->name('portal.admin.intake.store');
    Route::get('/intake/{child}', [IntakeController::class, 'show'])->name('portal.admin.intake.show');
    Route::put('/intake/{child}', [IntakeController::class, 'update'])->name('portal.admin.intake.update');
    Route::post('/intake/{child}/transition', [IntakeController::class, 'transition'])->name('portal.admin.intake.transition');

    Route::get('/matching', [MatchingController::class, 'index'])->name('portal.admin.matching');
    Route::post('/matching/children/{child}/match', [MatchingController::class, 'match'])->name('portal.admin.matching.match');
    Route::post('/matching/sponsorships/{sponsorship}/activate', [MatchingController::class, 'activate'])->name('portal.admin.matching.activate');
    Route::post('/matching/sponsorships/{sponsorship}/cancel', [MatchingController::class, 'cancel'])->name('portal.admin.matching.cancel');
    Route::post('/matching/sponsorships/{sponsorship}/complete', [MatchingController::class, 'complete'])->name('portal.admin.matching.complete');
});

Route::middleware(['auth.private', 'role:admin'])->prefix('portal/admin')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('portal.admin');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('portal.admin.reports');
    Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('portal.admin.reports.show');

    Route::get('/tables/{resource}', [AdminAjaxResourceController::class, 'page'])
        ->name('portal.admin.tables.show');

    Route::prefix('api')->group(function () {
        Route::get('/options/users', [AdminOptionsController::class, 'users'])
            ->name('portal.admin.api.options.users');
        Route::get('/options/children', [AdminOptionsController::class, 'children'])
            ->name('portal.admin.api.options.children');

        Route::name('portal.admin.api.resources.')->group(function () {
            Route::get('/{resource}', [AdminAjaxResourceController::class, 'index'])->name('index');
            Route::post('/{resource}', [AdminAjaxResourceController::class, 'store'])->name('store');
            Route::get('/{resource}/{id}', [AdminAjaxResourceController::class, 'show'])->name('show');
            Route::put('/{resource}/{id}', [AdminAjaxResourceController::class, 'update'])->name('update');
            Route::delete('/{resource}/{id}', [AdminAjaxResourceController::class, 'destroy'])->name('destroy');
        });
    });

    Route::get('/children', fn () => app(AdminAjaxResourceController::class)->page('children'))
        ->name('portal.admin.children');
    Route::post('/children', [AdminChildController::class, 'store'])->name('portal.admin.children.store');
    Route::put('/children/{child}', [AdminChildController::class, 'update'])->name('portal.admin.children.update');
    Route::post('/children/{child}/match', [AdminChildController::class, 'match'])->name('portal.admin.children.match');

    Route::get('/sponsors', fn () => app(AdminAjaxResourceController::class)->page('sponsors'))
        ->name('portal.admin.sponsors');
    Route::get('/donations', fn () => app(AdminAjaxResourceController::class)->page('donations'))
        ->name('portal.admin.donations');
    Route::post('/donations', [AdminDonationController::class, 'store'])->name('portal.admin.donations.store');

    Route::get('/volunteers', fn () => app(AdminAjaxResourceController::class)->page('volunteers'))
        ->name('portal.admin.volunteers');
    Route::put('/volunteers/{volunteer}', [AdminVolunteerController::class, 'update'])->name('portal.admin.volunteers.update');

    Route::get('/news', fn () => app(AdminAjaxResourceController::class)->page('news'))
        ->name('portal.admin.news');
    Route::post('/news', [AdminNewsPostController::class, 'store'])->name('portal.admin.news.store');

    Route::get('/audit-logs', fn () => app(AdminAjaxResourceController::class)->page('audit-logs'))
        ->name('portal.admin.audit-logs');
});

Route::middleware(['auth.private', 'role:sponsor'])->group(function () {
    Route::get('/portal/sponsor/evaluations/{termlyEvaluation}', [EducationSupportController::class, 'showEvaluation'])
        ->name('portal.sponsor.evaluations.show');
});

require __DIR__.'/comic.php';
require __DIR__.'/comic-payments.php';
require __DIR__.'/learning.php';
require __DIR__.'/notifications.php';
require __DIR__.'/events.php';
require __DIR__.'/feedback.php';
require __DIR__.'/security.php';
