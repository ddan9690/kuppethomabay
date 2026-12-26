<?php

use App\Http\Controllers\AgencyPayerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BbfMembershipController;
use App\Http\Controllers\ChronicIllnessInfoController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentUploadController;
use App\Http\Controllers\FacilityExperienceController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KnecReimbursementAnnouncementController;
use App\Http\Controllers\KnecReimbursementApplicationController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OfficialsController;
use App\Http\Controllers\PdfDownloadController;
use App\Http\Controllers\RingaSecurityPetitionController;
use App\Http\Controllers\SubCountyBbfRepController;
use App\Http\Controllers\TpdFeedbackController;
use App\Http\Controllers\YouthfulTeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/downloads', [HomeController::class, 'downloads'])->name('downloads');
Route::get('/bec-circulars', [HomeController::class, 'circulars'])->name('circulars');
Route::get('/petitions-memoranda', [HomeController::class, 'memoranda'])->name('petitions.memoranda');
Route::get('/documents/{documentUpload}/download', [HomeController::class, 'downloadDocument'])->name('documents.download');

// Ringa / Rachuonyo East & Kabondo Kasipul Security Petition Portal
Route::get('/petitions/ringa-security', [RingaSecurityPetitionController::class, 'create'])->name('petitions.ringa.create');
Route::post('/petitions/ringa-security', [RingaSecurityPetitionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('petitions.ringa.store');

Route::view('/bbf/by-laws-comparison', 'pages.frontend.welfare-reform-brief')->name('bbf.by-laws.comparison');
Route::view('/teacher-mental-health-awareness', 'pages.frontend.mental-health')->name('mental.health');
Route::view('/tsc/regulation-20-proposal', 'pages.frontend.tsc-regulation-20')->name('tsc.regulation20');
Route::view('/press-statements', 'pages.frontend.press-statements')->name('press.statements');
Route::view('/news/kuppet-homabay-graces-nyanza-term-2-regional-championship', 'pages.frontend.nyanza-championships')
    ->name('report.nyanza-championships');
Route::view('/cba-2025-2029-status', 'pages.frontend.cba-status-2025-2029')
    ->name('cba.status-2025-2029');
Route::view('/kuppet-homabay-health', 'pages.frontend.health.index')->name('health');
Route::view('/homabay-health-facilities', 'pages.frontend.health.health-facilities')->name('health.facilities');
Route::view('/kuppet-homabay-pro-rata-delegates-2026', 'pages.frontend.pro-rata-delegates')
    ->name('pro-rata-delegates');

Route::prefix('bec-office')->group(function () {
    Route::get('/', [OfficialsController::class, 'index'])->name('bec.officials');
    Route::get('/profile/executive-secretary/thomas-odhiambo', [OfficialsController::class, 'thomasOdhiambo'])->name('profile.thomas_odhiambo');
    Route::get('/profile/chairperson/peter-otieno', [OfficialsController::class, 'peterOtieno'])->name('profile.peter_otieno');
    Route::get('/profile/treasurer/tembo-mwadime', [OfficialsController::class, 'temboMwadime'])->name('profile.tembo_mwadime');
    Route::get('/profile/vice-chairperson/richard-otieno', [OfficialsController::class, 'richardOtieno'])->name('profile.richard_otieno');
    Route::get('/profile/assistant-treasurer/felix-odour', [OfficialsController::class, 'felixOdour'])->name('profile.felix_odour');
    Route::get('/profile/assistant-executive-secretary/kennedy-atanga', [OfficialsController::class, 'kennedyAtanga'])->name('profile.kennedy_atanga');
    Route::get('/profile/organising-secretary/churchill-aroko', [OfficialsController::class, 'churchillAroko'])->name('profile.churchill_aroko');
    Route::get('/profile/secretary-secondary/kennedy-osewe', [OfficialsController::class, 'kennedyOsewe'])->name('profile.kennedy_osewe');
    Route::get('/profile/secretary-junior-school/philip-adede', [OfficialsController::class, 'philipAdede'])->name('profile.philip_adede');
    Route::get('/profile/secretary-tertiary/lucas-okinda', [OfficialsController::class, 'lucasOkinda'])->name('profile.lucas_okinda');
    Route::get('/profile/gender-secretary/rose-okeyo', [OfficialsController::class, 'roseOkeyo'])->name('profile.rose_okeyo');
    Route::get('/profile/1st-assistant-gender-secretary/quinter-nyakiye', [OfficialsController::class, 'quinterNyakiye'])->name('profile.quinter_nyakiye');
    Route::get('/profile/2nd-assistant-gender-secretary/dancun-alaka', [OfficialsController::class, 'dancunAlaka'])->name('profile.dancun_alaka');
    Route::get('/profile/3rd-assistant-gender-secretary/anne-blessings', [OfficialsController::class, 'anneBlessings'])->name('profile.anne_blessings');
});

Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/bbf/register', [BbfMembershipController::class, 'create'])->name('bbf.register');
Route::post('/bbf/register', [BbfMembershipController::class, 'store'])->name('bbf.register.store');

Route::get('/kuppet-homabay-youthful-teachers-database-2026', [YouthfulTeacherController::class, 'create'])->name('youthful-teachers.create');
Route::post('/youthful-teachers', [YouthfulTeacherController::class, 'store'])->name('youthful-teachers.store');

Route::get('/KUPEPT-Homabay-SHA-chronic-illness-challenges-feedback', [ChronicIllnessInfoController::class, 'create'])->name('chronic-illness-infos.create');
Route::post('/KUPEPT-Homabay-SHA-chronic-illness-challenges-feedback', [ChronicIllnessInfoController::class, 'store'])->name('chronic-illness-infos.store');

Route::get('/agency-payer', [AgencyPayerController::class, 'create'])->name('agency_payer.create');
Route::post('/agency-payer', [AgencyPayerController::class, 'store'])->name('agency_payer.store');

// KNEC Examiner Reimbursements Public Application Portal
Route::get('/knec', [KnecReimbursementApplicationController::class, 'index'])->name('knec-reimbursements.index');
Route::get('/knec/{id}/{slug}', [KnecReimbursementApplicationController::class, 'create'])->name('knec-reimbursements.create');
Route::post('/knec-examiner-reimbursement/{id}/{slug}', [KnecReimbursementApplicationController::class, 'store'])->name('knec-reimbursements.store');

Route::post('/contact', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/claims', [ClaimController::class, 'index'])->name('bbf.claims.index');
Route::get('/claims/terms', [ClaimController::class, 'terms'])->name('bbf.claims.terms');
Route::post('/claims/terms/accept', [ClaimController::class, 'acceptTerms'])->name('bbf.claims.terms.accept');
Route::get('/claims/submit', [ClaimController::class, 'create'])->name('bbf.claims.create');
Route::post('/bbf/claims', [ClaimController::class, 'store'])->name('bbf.claims.store');

Route::get('/KUPPET-Homabay-SHA-experience-report', [FacilityExperienceController::class, 'create'])->name('sha.facility_experience.create');
Route::post('/KUPPET-Homabay-SHA-experience-report', [FacilityExperienceController::class, 'store'])->name('facility_experience.store');

Route::get('/tpdfeedback', [TpdFeedbackController::class, 'create'])->name('tpd.feedback.create');
Route::post('/tpdfeedback', [TpdFeedbackController::class, 'store'])->name('tpd.feedback.store');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('password/reset', [AuthController::class, 'showResetForm'])->name('password.request');
    Route::post('password/reset', [AuthController::class, 'changePassword'])->name('password.reset');
    Route::get('agency-payers', [AgencyPayerController::class, 'index'])->name('agency_payer.index');
    Route::get('agency-payers/pdf', [PdfDownloadController::class, 'agencyPayers'])->name('agency_payer.pdf');
});

Route::middleware(['auth', 'role:executive|organising-secretary|super-admin'])->group(function () {
    Route::prefix('admin/bbf')->group(function () {
        Route::get('applications', [BbfMembershipController::class, 'applications'])->name('bbf.applications.index');
        Route::get('members/{id}', [BbfMembershipController::class, 'show'])->name('bbf.members.show');
        Route::post('members/{id}/approve', [BbfMembershipController::class, 'approve'])->name('bbf.members.approve');
        Route::post('members/{id}/reject', [BbfMembershipController::class, 'reject'])->name('bbf.members.reject');
        Route::get('applications/pdf', [PdfDownloadController::class, 'bbfPendingApplications'])->name('bbf.applications.pending.pdf');
        Route::get('/youthful-teachers/pdf', [PdfDownloadController::class, 'youthfulTeachers'])->name('youthful-teachers.pdf');
        Route::get('/users', [DashboardController::class, 'users'])->name('admin.users.index');
    });

    Route::prefix('admin/youthful-teachers')->group(function () {
        Route::get('/', [YouthfulTeacherController::class, 'index'])->name('youthful-teachers.index');
    });

    Route::prefix('sha-reports')->group(function () {
        Route::get('sha-reports/pdf', [PdfDownloadController::class, 'shaFacilityReports'])->name('sha.reports.pdf');
    });

    Route::prefix('admin/sub-county-reps')->group(function () {
        Route::get('/', [SubCountyBbfRepController::class, 'index'])->name('sub_county_bbf_reps.index');
        Route::get('create', [SubCountyBbfRepController::class, 'add'])->name('sub_county_bbf_reps.create');
        Route::post('store', [SubCountyBbfRepController::class, 'store'])->name('sub_county_bbf_reps.store');
        Route::get('{subCountyBbfRep}', [SubCountyBbfRepController::class, 'show'])->name('sub_county_bbf_reps.show');
        Route::put('{subCountyBbfRep}', [SubCountyBbfRepController::class, 'update'])->name('sub_county_bbf_reps.update');
        Route::delete('{subCountyBbfRep}', [SubCountyBbfRepController::class, 'destroy'])->name('sub_county_bbf_reps.destroy');
    });

    // KNEC Examiner Reimbursements Admin Backend Routes
    Route::prefix('admin/knec-reimbursements')->name('admin.knec-reimbursements.')->group(function () {
        // Announcements Management
        Route::get('/', [KnecReimbursementAnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [KnecReimbursementAnnouncementController::class, 'create'])->name('create');
        Route::post('/', [KnecReimbursementAnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/{slug?}', [KnecReimbursementAnnouncementController::class, 'show'])->name('show');
        Route::get('/{announcement}/{slug?}/edit', [KnecReimbursementAnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{announcement}', [KnecReimbursementAnnouncementController::class, 'update'])->name('update');
        Route::patch('/{announcement}/status', [KnecReimbursementAnnouncementController::class, 'toggleStatus'])->name('status');
        Route::delete('/{announcement}', [KnecReimbursementAnnouncementController::class, 'destroy'])->name('destroy');

        // Applications Management under Announcements
        Route::get('/{announcement}/{slug?}/applications', [KnecReimbursementApplicationController::class, 'index'])->name('applications');
        Route::get('/application/{application}', [KnecReimbursementApplicationController::class, 'show'])->name('application.show');
        Route::get('/application/{application}/edit', [KnecReimbursementApplicationController::class, 'edit'])->name('application.edit');
        Route::put('/application/{application}', [KnecReimbursementApplicationController::class, 'update'])->name('application.update');
        Route::delete('/application/{application}', [KnecReimbursementApplicationController::class, 'destroy'])->name('application.destroy');
    });

    Route::prefix('admin/news')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('admin.news.index');
        Route::get('create', [NewsController::class, 'create'])->name('admin.news.create');
        Route::post('/', [NewsController::class, 'store'])->name('admin.news.store');
        Route::get('{news}/edit', [NewsController::class, 'edit'])->name('admin.news.edit');
        Route::put('{news}', [NewsController::class, 'update'])->name('admin.news.update');
        Route::delete('{news}', [NewsController::class, 'destroy'])->name('admin.news.destroy');
    });

    Route::prefix('admin/document-uploads')->name('admin.document_uploads.')->middleware(['auth', 'role:executive|organising-secretary|super-admin'])->group(function () {
        Route::get('/', [DocumentUploadController::class, 'index'])->name('index');
        Route::post('/', [DocumentUploadController::class, 'store'])->name('store');
        Route::get('/{documentUpload}/download', [DocumentUploadController::class, 'download'])->name('download');
        Route::delete('/{documentUpload}', [DocumentUploadController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin')->group(function () {
        // Ringa Security Petition Admin Management & Exports
        Route::get('/petitions/ringa-security', [RingaSecurityPetitionController::class, 'index'])->name('admin.petitions.ringa.index');
        Route::get('/petitions/ringa-security/pdf', [RingaSecurityPetitionController::class, 'exportPdf'])->name('admin.petitions.ringa.pdf');
        Route::get('/petitions/ringa-security/csv', [RingaSecurityPetitionController::class, 'exportCsv'])->name('admin.petitions.ringa.csv');
        Route::delete('/petitions/ringa-security/{petition}', [RingaSecurityPetitionController::class, 'destroy'])->name('admin.petitions.ringa.destroy');

        Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
        Route::get('feedback/pdf', [PdfDownloadController::class, 'feedback'])->name('feedback.pdf');
        Route::get('/feedback/{id}', [FeedbackController::class, 'show'])->name('feedback.show');
        Route::get('/admin/facility-experiences', [FacilityExperienceController::class, 'index'])->name('facility_experience.index');

        Route::get('/sha-chronic-illness-reports', [ChronicIllnessInfoController::class, 'index'])->name('chronic-illness-infos.index');
        Route::get('/sha-chronic-illness-reports/pdf', [PdfDownloadController::class, 'chronicIllnessReports'])->name('chronic-illness.pdf');
        Route::get('knec-reimbursements/announcements/{id}/pdf', [PdfDownloadController::class, 'knecReimbursementApplications'])
            ->name('knec-reimbursements.pdf');

        Route::get('/tpd-feedback', [TpdFeedbackController::class, 'index'])->name('tpd-feedback.index');
        Route::get('/tpd-feedback/pdf', [PdfDownloadController::class, 'tpdFeedbackReports'])->name('tpd-feedback.pdf');
    });
});