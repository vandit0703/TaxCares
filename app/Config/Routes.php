<?php

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */

$routes = Services::routes();

/*
|--------------------------------------------------------------------------
| Default Settings
|--------------------------------------------------------------------------
*/
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('home\HomeController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
$routes->get('/', 'home\HomeController::index');
$routes->get('home', 'home\HomeController::index');

/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/
$routes->get('about', 'aboutus\AboutController::index');
$routes->get('contact', 'contactus\ContactController::index');
$routes->post('contact/submit', 'contactus\InquiryController::submit');
$routes->post('contact/send-enquiry', 'contactus\InquiryController::submit');
$routes->post('ca-assistance/submit', 'home\CaAssistanceController::submit');
$routes->get('pricing', 'pricing\PricingController::index');
$routes->get('terms', 'privacy_terms\TermsController::index');
$routes->get('privacy', 'privacy_terms\PrivacyController::index');
$routes->post('newsletter/subscribe', 'newsletter\NewsletterController::subscribe');

/*
|--------------------------------------------------------------------------
| Services
|--------------------------------------------------------------------------
*/
$routes->get('services/private-limited-company', 'services\pvtltdcompany\PvtLtdCompanyController::index');
$routes->get('services/limited-liability-partnership', 'services\llp\LlpController::index');
$routes->get('services/one-person-company', 'services\opc\OpcController::index');
$routes->get('services/sole-proprietorship', 'services\sp\SoleProprietorshipController::index');
$routes->get('services/partnership-firm', 'services\pf\PartnershipFirmController::index');
$routes->get('services/any-other-firm-registration', 'services\aofr\AnyOtherFirmRegistrationController::index');

/*
|--------------------------------------------------------------------------
| GST
|--------------------------------------------------------------------------
*/
$routes->get('tax/gst-registration', 'taxation\gst\GSTRegistrationController::index');
$routes->get('tax/gst-registrationv', 'taxation\gst\GSTRegistrationVController::index');
$routes->post('tax/gst-registrationv/submit', 'taxation\gst\GSTRegistrationVController::submit');
$routes->get('tax/gst-filing', 'taxation\gst\GSTFilingController::index');
$routes->get('tax/gst-notices', 'taxation\gst\GSTNoticesController::index');
$routes->get('tax/gst-notices/(:num)', 'taxation\gst\GSTNoticesController::index/$1');
$routes->post('tax/gst-notices/fetch/(:num)', 'taxation\gst\GSTNoticesController::fetch/$1');
$routes->get('tax/gst-reports', 'taxation\gst\GSTReportsController::index');
$routes->get('tax/gst-reports/gstr1', 'taxation\gst\GSTReportsController::gstr1');
$routes->get('tax/gst-reports/gstr2b', 'taxation\gst\GSTReportsController::gstr2b');
$routes->get('tax/gst-reports/gstr3b', 'taxation\gst\GSTReportsController::gstr3b');
$routes->get('tax/gst-reports/summary', 'taxation\gst\GSTReportsController::summary');
$routes->get('tax/gst-reports/gstr2b/summary', 'taxation\gst\GSTReportsController::gstr2bSummary');
$routes->get('tax/gst-reports/gstr3b/summary', 'taxation\gst\GSTReportsController::gstr3bSummary');
$routes->get('tax/gstr-9', 'taxation\gst\GSTR9Controller::index');
$routes->get('tax/gstr-9c-audit', 'taxation\gst\GSTR9CController::index');

/* B2B Invoice Entry */
$routes->get('tax/gst-parties', 'taxation\gst\GstPartiesController::index');
$routes->get('gst/search-gstin', 'taxation\gst\GstPartiesController::searchGstin');
$routes->get('tax/gst-parties/search-gstin', 'taxation\gst\GstPartiesController::searchGstin');
$routes->post('tax/gst-parties/send-otp', 'taxation\gst\GstPartiesController::sendOtp');
$routes->post('tax/gst-parties/verify-otp', 'taxation\gst\GstPartiesController::verifyOtp');
$routes->post('tax/gst-parties/save', 'taxation\gst\GstPartiesController::save');
$routes->get('tax/gst-parties/logout-portal', 'taxation\gst\GstPartiesController::logoutPortal');


$routes->get('tax/gst-ledger-balance/(:segment)', 'taxation\gst\GstPartiesController::ledger_balance/$1');
$routes->post('tax/gst-ledger-balance/ajax-get-data', 'taxation\gst\GstPartiesController::ajax_get_ledger_data');
$routes->post('tax/gst-return-status/(:num)', 'taxation\gst\GSTReturnStatusController::fetch/$1');

// orignal
$routes->get('tax/gst-return-before/(:segment)', 'taxation\gst\GstReturnController::before_select/$1');




$routes->get('tax/gst-return/(:segment)', 'taxation\gst\GstReturnController::select/$1');
$routes->get('tax/gst-return/(:segment)/gstr1', 'taxation\gst\GstReturnController::gstr1Index/$1');
$routes->get('tax/gst-return/(:segment)/gstr1a', 'taxation\gst\GstReturnController::gstr1aIndex/$1');
$routes->get('tax/gst-return/(:segment)/gstr1a/form', 'taxation\gst\GstReturnController::gstr1aForm/$1');

$routes->get('tax/gst-return/(:segment)/gstr1-form', 'taxation\gst\GstReturnController::gstr1Form/$1');

$routes->get('tax/gst-return/(:segment)/gstr2b', 'taxation\gst\GstReturnController::gstr2bIndex/$1');
$routes->get('tax/gst-return/(:segment)/gstr2b/download', 'taxation\gst\GstReturnController::downloadGstr2b/$1');
$routes->get('tax/gst-return/(:segment)/gstr2b/(:segment)', 'taxation\gst\GstReturnController::gstr2bSection/$1/$2');
$routes->get('tax/gst-return/(:segment)/gstr3b', 'taxation\gst\GstReturnController::gstr3bIndex/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/save-data', 'taxation\gst\GstReturnController::saveGstr3bData/$1');
$routes->get('tax/gst-return/(:segment)/gstr3b/payment', 'taxation\gst\GstReturnController::gstr3bSection/$1/payment');
$routes->get('tax/gst-return/(:segment)/gstr3b/payment/challan/download', 'taxation\gst\GstReturnController::downloadGstr3bChallan/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/payment/summary/fetch', 'taxation\gst\GstReturnController::fetchGstr3bOfficialSummary/$1');
$routes->get('tax/gst-return/(:segment)/gstr3b/payment/summary', 'taxation\gst\GstReturnController::gstr3bOfficialSummary/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/payment/summary/confirm', 'taxation\gst\GstReturnController::confirmGstr3bOfficialSummary/$1');
$routes->get('tax/gst-return/(:segment)/gstr3b/evc', 'taxation\gst\GstReturnController::gstr3bEvcVerification/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/evc/request', 'taxation\gst\GstReturnController::requestGstr3bEvcOtp/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/payment/challan', 'taxation\gst\GstReturnController::generateChallanGstr3b/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/payment/offset', 'taxation\gst\GstReturnController::offsetGstr3b/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/file', 'taxation\gst\GstReturnController::fileGstr3b/$1');
$routes->post('tax/gst-return/(:segment)/gstr3b/table/(:segment)/save', 'taxation\gst\GstReturnController::saveGstr3bTable/$1/$2');
$routes->get('tax/gst-return/(:segment)/gstr3b/(:segment)', 'taxation\gst\GstReturnController::gstr3bSection/$1/$2');
$routes->get('tax/gst-invoice', 'taxation\gst\GstInvoiceController::index');
$routes->get('tax/gst-invoice/add', 'taxation\gst\GstInvoiceController::add');
$routes->get('tax/gst-invoice/edit/(:num)', 'taxation\gst\GstInvoiceController::edit/$1');
$routes->post('tax/gst-invoice/save', 'taxation\gst\GstInvoiceController::save');
$routes->post('tax/gst-invoice/delete', 'taxation\gst\GstInvoiceController::delete');
$routes->post('tax/gst-invoice/validate-gstin', 'taxation\gst\GstInvoiceController::validate_gstin');

/* B2CS Invoice Entry */
$routes->get('gst/b2cs', 'taxation\gst\B2csController::index');
$routes->get('gst/b2cs/add', 'taxation\gst\B2csController::add');
$routes->post('gst/b2cs/save', 'taxation\gst\B2csController::save');
$routes->post('gst/b2cs/delete', 'taxation\gst\B2csController::delete');

/* Nil Rated, Exempted & Non-GST Supplies */
$routes->get('gst/nil-exempt-non-gst', 'taxation\gst\NilExemptController::index');
$routes->post('gst/nil-exempt-non-gst/save', 'taxation\gst\NilExemptController::save');

/* Credit / Debit Notes */
$routes->get('gst/credit-debit-notes', 'taxation\gst\CreditDebitController::index');
$routes->get('gst/credit-debit-notes/add', 'taxation\gst\CreditDebitController::add');
$routes->post('gst/credit-debit-notes/save', 'taxation\gst\CreditDebitController::save');

/* HSN Summary */
$routes->get('gst/hsn-summary', 'taxation\gst\HsnController::index');
$routes->get('gst/hsn-summary/add', 'taxation\gst\HsnController::add');
$routes->post('gst/hsn-summary/save', 'taxation\gst\HsnController::save');
$routes->post('gst/hsn-summary/delete', 'taxation\gst\HsnController::delete');
$routes->get('gst/search-hsn', 'taxation\gst\GstReturnController::searchHsn');

/* Documents Issued */
$routes->get('gst/documents-issued', 'taxation\gst\DocumentsIssuedController::index');
$routes->post('gst/documents-issued/save', 'taxation\gst\DocumentsIssuedController::save');
$routes->post('gst/documents-issued/delete', 'taxation\gst\DocumentsIssuedController::delete');
$routes->post('gst/save-meta', 'taxation\gst\GstReturnController::saveMeta');
$routes->post('gst/save/(:segment)', 'taxation\gst\GstReturnController::saveTable/$1');
$routes->get('gst/generate-json', 'taxation\gst\GstReturnController::generateJson');
$routes->get('gst/preview-json', 'taxation\gst\GstReturnController::previewJson');
$routes->get('gst/preview-summary-fragment', 'taxation\gst\GstReturnController::previewSummaryFragment');
$routes->post('gst/provider/save-gstr1', 'taxation\gst\GstReturnController::saveToProvider');
$routes->get('gst/provider/check-status', 'taxation\gst\GstReturnController::checkUploadStatus');
$routes->post('gst/provider/proceed-to-file', 'taxation\gst\GstReturnController::proceedToProviderFile');
$routes->get('gst/provider/fetch-summary', 'taxation\gst\GstReturnController::fetchPortalSummary');
$routes->post('gst/provider/request-evc-otp', 'taxation\gst\GstReturnController::requestProviderEvcOtp');
$routes->post('gst/provider/file-gstr1', 'taxation\gst\GstReturnController::fileProviderReturn');
$routes->get('gst/provider/check-final-status', 'taxation\gst\GstReturnController::checkFinalFilingStatus');
$routes->post('gst/clear-all', 'taxation\gst\GstReturnController::clearAll');

// GSTR-1A reuses the GSTR-1 local editor, but keeps drafts and actions type-scoped.
$routes->get('gst/gstr1a/hsn-summary', 'taxation\gst\HsnController::index/GSTR1A');
$routes->get('gst/gstr1a/documents-issued', 'taxation\gst\DocumentsIssuedController::index/GSTR1A');
$routes->get('gst/gstr1a/b2cs', 'taxation\gst\B2csController::index/GSTR1A');
$routes->get('gst/gstr1a/nil-exempt-non-gst', 'taxation\gst\NilExemptController::index/GSTR1A');
$routes->get('gst/gstr1a/credit-debit-notes', 'taxation\gst\CreditDebitController::index/GSTR1A');
$routes->get('gst/gstr1a/search-hsn', 'taxation\gst\GstReturnController::searchHsn');
$routes->post('gst/gstr1a/save-meta', 'taxation\gst\GstReturnController::saveMeta/GSTR1A');
$routes->post('gst/gstr1a/save/(:segment)', 'taxation\gst\GstReturnController::saveTable/$1/GSTR1A');
$routes->get('gst/gstr1a/generate-json', 'taxation\gst\GstReturnController::generateJson/GSTR1A');
$routes->get('gst/gstr1a/preview-json', 'taxation\gst\GstReturnController::previewJson/GSTR1A');
$routes->get('gst/gstr1a/preview-summary-fragment', 'taxation\gst\GstReturnController::previewSummaryFragment/GSTR1A');
$routes->post('gst/gstr1a/provider/save-gstr1', 'taxation\gst\GstReturnController::saveToProvider/GSTR1A');
$routes->get('gst/gstr1a/provider/check-status', 'taxation\gst\GstReturnController::checkUploadStatus/GSTR1A');
$routes->post('gst/gstr1a/provider/proceed-to-file', 'taxation\gst\GstReturnController::proceedToProviderFile/GSTR1A');
$routes->get('gst/gstr1a/provider/fetch-summary', 'taxation\gst\GstReturnController::fetchPortalSummary/GSTR1A');
$routes->post('gst/gstr1a/provider/request-evc-otp', 'taxation\gst\GstReturnController::requestProviderEvcOtp/GSTR1A');
$routes->post('gst/gstr1a/provider/file-gstr1', 'taxation\gst\GstReturnController::fileProviderReturn/GSTR1A');
$routes->get('gst/gstr1a/provider/check-final-status', 'taxation\gst\GstReturnController::checkFinalFilingStatus/GSTR1A');
$routes->post('gst/gstr1a/clear-all', 'taxation\gst\GstReturnController::clearAll/GSTR1A');

/*
|--------------------------------------------------------------------------
| Income Tax
|--------------------------------------------------------------------------
*/
$routes->get('tax/itr-parties', 'taxation\incometax\ItrPartiesController::index');
$routes->post('tax/itr-parties/save', 'taxation\incometax\ItrPartiesController::save');
$routes->post('tax/itr-parties/update/(:num)', 'taxation\incometax\ItrPartiesController::update/$1');
$routes->post('tax/itr-parties/delete/(:num)', 'taxation\incometax\ItrPartiesController::delete/$1');
$routes->get('tax/itr-parties/select/(:num)', 'taxation\incometax\ItrPartiesController::select/$1');
$routes->get('tax/itr-parties/(:num)/documents', 'taxation\incometax\ItrPartiesController::documents/$1');
$routes->post('tax/itr-parties/(:num)/documents/upload', 'taxation\incometax\ItrPartiesController::uploadDocument/$1');
$routes->post('tax/itr-parties/(:num)/documents/(:num)/delete', 'taxation\incometax\ItrPartiesController::deleteDocument/$1/$2');
$routes->get('tax/itr-parties/(:num)/documents/(:num)/download', 'taxation\incometax\ItrPartiesController::downloadDocument/$1/$2');
$routes->get('tax/itr-filings/(:num)/invoice', 'itr_forms\PaymentController::invoice/$1');
$routes->get('tax/it-salaried', 'taxation\incometax\ITSalariedController::index');
$routes->get('tax/it-business-profession', 'taxation\incometax\ITBusinessController::index');
$routes->get('tax/it-notices-assessments', 'taxation\incometax\ITNoticeController::index');
$routes->get('tax/it-audit', 'taxation\incometax\ITAuditController::index');

/*
|--------------------------------------------------------------------------
| ITR Wizard
|--------------------------------------------------------------------------
*/
$routes->group('itr-wizard', static function ($routes) {
    $routes->get('/', 'itr_forms\IncomeSourceController::index');
    $routes->post('submit', 'itr_forms\IncomeSourceController::submit');
    $routes->post('request-callback', 'itr_forms\IncomeSourceController::requestCallback');

    $routes->get('basic', 'itr_forms\BasicDetailsController::index');
    $routes->post('basic/submit', 'itr_forms\BasicDetailsController::submit');

    $routes->get('address', 'itr_forms\AddressDetailsController::index');
    $routes->post('address/submit', 'itr_forms\AddressDetailsController::submit');

    $routes->get('salary', 'itr_forms\SalaryDetailsController::index');
    $routes->post('salary/submit', 'itr_forms\SalaryDetailsController::submit');

    $routes->get('house-property', 'itr_forms\HousePropertyController::index');
    $routes->post('house-property/submit', 'itr_forms\HousePropertyController::submit');

    $routes->get('financial', 'itr_forms\FinancialDetailsController::index');
    $routes->post('financial/submit', 'itr_forms\FinancialDetailsController::submit');

    $routes->get('presumptive-income', 'itr_forms\PresumptiveIncomeController::index');
    $routes->post('presumptive-income/submit', 'itr_forms\PresumptiveIncomeController::submit');

    $routes->get('other-income', 'itr_forms\OtherIncomeSourceController::index');
    $routes->post('other-income/submit', 'itr_forms\OtherIncomeSourceController::submit');

    $routes->get('deduction', 'itr_forms\DeductionController::index');
    $routes->post('deduction/submit', 'itr_forms\DeductionController::submit');

    $routes->get('bank-details', 'itr_forms\BankDetailsController::index');
    $routes->post('bank-details/submit', 'itr_forms\BankDetailsController::submit');

    $routes->get('prepaid-taxes', 'itr_forms\PrepaidTaxesController::index');
    $routes->post('prepaid-taxes/submit', 'itr_forms\PrepaidTaxesController::submit');

    $routes->get('extra-details', 'itr_forms\ExtraDetailsController::index');
    $routes->post('extra-details/submit', 'itr_forms\ExtraDetailsController::submit');

    $routes->get('computation', 'itr_forms\ComputationController::index');
    $routes->post('computation/submit', 'itr_forms\ComputationController::submit');

    $routes->get('summary', 'itr_forms\SummaryController::index');
    $routes->post('summary/submit', 'itr_forms\SummaryController::submit');
    $routes->get('summary/success', 'itr_forms\SummaryController::success');
    $routes->get('summary/download-computation', 'itr_forms\SummaryController::downloadComputation');

    // Payment & Coupon routes — protected by the same auth + CSRF filters as the rest of itr-wizard
    $routes->post('payment/create-order', 'itr_forms\PaymentController::createOrder');
    $routes->post('payment/verify', 'itr_forms\PaymentController::verifyPayment');
    $routes->post('coupon/apply', 'itr_forms\PaymentController::applyCoupon');
    $routes->post('coupon/remove', 'itr_forms\PaymentController::removeCoupon');
});

/*
|--------------------------------------------------------------------------
| Razorpay Webhook — NO CSRF, NO auth (Razorpay server-to-server)
|--------------------------------------------------------------------------
*/
$routes->post('razorpay/webhook', 'itr_forms\PaymentController::webhook');
/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
$routes->get('register', 'auth\RegisterController::index');
$routes->post('auth/register/email', 'auth\RegisterController::email');
$routes->post('auth/register/verify-otp', 'auth\RegisterController::verifyOtp');
$routes->post('auth/register/store', 'auth\RegisterController::store');
$routes->post('auth/register/resend-otp', 'auth\RegisterController::resendOtp');

$routes->get('login', 'auth\LoginController::index');
$routes->post('auth/login/email', 'auth\LoginController::email');
$routes->post('auth/login/verify-otp', 'auth\LoginController::verifyOtp');
$routes->post('auth/login/store', 'auth\LoginController::store');
$routes->post('auth/login/resend-otp', 'auth\LoginController::resendOtp');

$routes->get('logout', 'auth\LoginController::logout');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
$routes->get('dashboard', 'home\DashboardController::index');
$routes->post('dashboard/notifications/mark-read', 'home\DashboardController::markNotificationRead');
$routes->post('dashboard/notifications/mark-all-read', 'home\DashboardController::markAllNotificationsRead');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
$routes->get('profile', 'home\ProfileController::index');
$routes->post('profile/update', 'home\ProfileController::update');

/*
|--------------------------------------------------------------------------
| Notifications / Settings / Support
|--------------------------------------------------------------------------
*/
$routes->get('notifications', 'home\NotificationsController::index');
$routes->get('settings', 'home\SettingsController::index');
$routes->get('support', 'home\SupportController::index');

/*
|--------------------------------------------------------------------------
| Document Management
|--------------------------------------------------------------------------
*/
$routes->get('documents', 'home\DocumentsController::index');
$routes->post('documents/upload', 'home\DocumentsController::upload');
$routes->post('documents/delete/(:num)', 'home\DocumentsController::delete/$1');
$routes->get('documents/download/(:num)', 'home\DocumentsController::download/$1');

$routes->get('migrate', 'MigrateController::index');

/*
|--------------------------------------------------------------------------
| Admin Authentication (Guest) Routes
|--------------------------------------------------------------------------
*/
$routes->get('admin/login', 'admin\AuthController::login');
$routes->post('admin/login', 'admin\AuthController::attemptLogin');
$routes->get('admin/forgot-password', 'admin\AuthController::forgotPassword');
$routes->post('admin/forgot-password', 'admin\AuthController::sendResetLink');
$routes->get('admin/reset-password/(:any)', 'admin\AuthController::resetPassword/$1');
$routes->post('admin/reset-password/(:any)', 'admin\AuthController::updatePassword/$1');

/*
|--------------------------------------------------------------------------
| Admin Panel Group (Protected by 'admin' filter)
|--------------------------------------------------------------------------
*/
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'admin\DashboardController::index');

    // Search
    $routes->get('search', 'admin\SearchController::index');

    // Admin Users
    $routes->get('admin-users', 'admin\AdminUsersController::index');
    $routes->get('admin-users/create', 'admin\AdminUsersController::create');
    $routes->post('admin-users', 'admin\AdminUsersController::store');
    $routes->get('admin-users/(:num)/edit', 'admin\AdminUsersController::edit/$1');
    $routes->post('admin-users/(:num)', 'admin\AdminUsersController::update/$1');
    $routes->post('admin-users/(:num)/status', 'admin\AdminUsersController::updateStatus/$1');

    // Roles & Permissions
    $routes->get('roles', 'admin\RolesController::index');
    $routes->get('roles/create', 'admin\RolesController::create');
    $routes->post('roles', 'admin\RolesController::store');
    $routes->get('roles/(:num)/edit', 'admin\RolesController::edit/$1');
    $routes->post('roles/(:num)', 'admin\RolesController::update/$1');
    $routes->post('roles/(:num)/delete', 'admin\RolesController::delete/$1');

    // Customers (Users)
    $routes->get('users', 'admin\UsersController::index');
    $routes->post('users/(:num)/roles', 'admin\UsersController::updateRoles/$1');
    $routes->get('users/(:num)/documents', 'admin\UsersController::documents/$1');
    $routes->post('users/(:num)/documents/update-limit', 'admin\UsersController::updateLimit/$1');
    $routes->post('users/(:num)/documents/(:num)/delete', 'admin\UsersController::deleteDocument/$1/$2');
    $routes->get('users/(:num)/documents/(:num)/download', 'admin\UsersController::downloadDocument/$1/$2');
    $routes->post('users/(:num)/documents/upload', 'admin\UsersController::uploadDocument/$1');
    $routes->post('users/(:num)/delete', 'admin\UsersController::delete/$1');
    $routes->post('users/(:num)/send-email', 'admin\UsersController::sendEmail/$1');
    $routes->post('users/bulk-delete', 'admin\UsersController::bulkDelete');

    // Inquiries
    $routes->get('inquiries', 'admin\InquiriesController::index');
    $routes->post('inquiries/(:num)/status', 'admin\InquiriesController::updateStatus/$1');
    $routes->post('inquiries/(:num)/update', 'admin\InquiriesController::update/$1');
    $routes->post('inquiries/(:num)/inline-update', 'admin\InquiriesController::inlineUpdate/$1');
    $routes->get('inquiries/export', 'admin\InquiriesController::export');
    $routes->post('inquiries/(:num)/delete', 'admin\InquiriesController::delete/$1');
    $routes->post('inquiries/bulk-delete', 'admin\InquiriesController::bulkDelete');
    $routes->post('inquiries/(:num)/send-email', 'admin\InquiriesController::sendEmail/$1');
    $routes->post('inquiries/(:num)/save-row', 'admin\InquiriesController::saveRow/$1');

    // CA Assistance Requests
    $routes->get('ca-assistance-requests', 'admin\CaAssistanceRequestsController::index');
    $routes->post('ca-assistance-requests/(:num)/update', 'admin\CaAssistanceRequestsController::update/$1');

    // GST Registration Inquiries
    $routes->get('gst-registration-inquiries', 'admin\GstRegistrationInquiriesController::index');
    $routes->get('gst-registration-inquiries/(:num)', 'admin\GstRegistrationInquiriesController::show/$1');
    $routes->post('gst-registration-inquiries/(:num)/status', 'admin\GstRegistrationInquiriesController::updateStatus/$1');
    $routes->post('gst-registration-inquiries/(:num)/delete', 'admin\GstRegistrationInquiriesController::delete/$1');
    $routes->get('gst-registration-inquiries/download/(:num)/(:any)', 'admin\GstRegistrationInquiriesController::downloadFile/$1/$2');

    // Subscribers
    $routes->get('subscribers', 'admin\SubscribersController::index');
    $routes->post('subscribers/(:num)/status', 'admin\SubscribersController::updateStatus/$1');

    // Notifications
    $routes->get('notifications', 'admin\NotificationsController::index');
    $routes->get('notifications/create', 'admin\NotificationsController::create');
    $routes->post('notifications', 'admin\NotificationsController::store');

    // ITR Filings
    $routes->get('itr-filings', 'admin\ItrFilingsController::index');
    $routes->get('itr-filings/(:num)', 'admin\ItrFilingsController::show/$1');
    $routes->post('itr-filings/(:num)/status', 'admin\ItrFilingsController::updateStatus/$1');
    $routes->get('itr-filings/(:num)/pdf', '\App\Controllers\itr_forms\SummaryController::downloadComputation/$1');
    $routes->get('itr-filings/(:num)/invoice', 'admin\ItrFilingsController::invoice/$1');
    $routes->post('itr-filings/(:num)/delete', 'admin\ItrFilingsController::delete/$1');
    $routes->post('itr-filings/bulk-delete', 'admin\ItrFilingsController::bulkDelete');
    $routes->get('payments', 'admin\PaymentsController::index');

    // GST Parties
    $routes->get('gst-parties', 'admin\GstPartiesController::index');
    $routes->post('gst-parties/(:num)/status', 'admin\GstPartiesController::updateStatus/$1');
    $routes->post('gst-parties/(:num)/delete', 'admin\GstPartiesController::delete/$1');
    $routes->post('gst-parties/bulk-delete', 'admin\GstPartiesController::bulkDelete');

    // GST Filings
    $routes->get('gst-filings', 'admin\GstFilingsController::index');
    $routes->post('gst-filings/(:num)/status', 'admin\GstFilingsController::updateStatus/$1');
    $routes->post('gst-filings/(:num)/delete', 'admin\GstFilingsController::delete/$1');
    $routes->post('gst-filings/bulk-delete', 'admin\GstFilingsController::bulkDelete');

    // Activity Logs
    $routes->get('activity-logs', 'admin\ActivityLogsController::index');

    // Coupons & Discounts
    $routes->get('coupons', 'admin\CouponsController::index');
    $routes->get('coupons/create', 'admin\CouponsController::create');
    $routes->post('coupons', 'admin\CouponsController::store');
    $routes->get('coupons/(:num)/edit', 'admin\CouponsController::edit/$1');
    $routes->post('coupons/(:num)', 'admin\CouponsController::update/$1');
    $routes->post('coupons/(:num)/status', 'admin\CouponsController::updateStatus/$1');
    $routes->post('coupons/(:num)/delete', 'admin\CouponsController::delete/$1');

    // Settings
    $routes->get('settings', 'admin\SettingsController::index');
    $routes->post('settings', 'admin\SettingsController::update');

    // Logout
    $routes->get('logout', 'admin\AuthController::logout');
});

$routes->group('developer', static function ($routes) {
    $routes->get('login', 'developer\DeveloperController::login');
    $routes->post('login/submit', 'developer\DeveloperController::processLogin');
    $routes->get('settings', 'developer\DeveloperController::settings');
    $routes->post('settings/save', 'developer\DeveloperController::saveSettings');
    $routes->get('logout', 'developer\DeveloperController::logout');
});


