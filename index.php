<?php
require_once('./controller/Page/AdminPage.php');
require_once('./_Helpers.php');

use _Helpers\RouteHelper;
use _Helpers\ServerHandler;
use _Helpers\ToolHelper;

$toolHelper=new ToolHelper();

$serverHandler=new ServerHandler();

$serverHandler->DebugMode(true);

// Get the current URL path including query string
// Use config.php for environment config
$config = require(__DIR__ . '/config.php');
$urlDomainPath = $config['serverpathname'];
// Define a mapping of routes to their corresponding actions


$routes = [
    /**
     * pages
     * admin pages
     */
    $urlDomainPath.'admin/' => 'useAdminDashboardPage',
    

    /**
     * pages
     * users pages
     */
    $urlDomainPath.'' => 'useAdminDashboardPage',
    $urlDomainPath.'artisansmgmt/' => 'useArtisanMgmtPage',
    $urlDomainPath.'artisandetails/' => 'useArtisanDetailsPage',
    $urlDomainPath.'artisanKYCdetail/' => 'useArtisanKYCDetailPage',
    $urlDomainPath.'servicemgmt/' => 'useServicesMgmtPage',
    $urlDomainPath.'serviceslist/' => 'useServicesListPage',
    $urlDomainPath.'jobcategorymgmt/' => 'useJobCategoryMgmtPage',
    $urlDomainPath.'jobsubcategorymgmt/' => 'useJobSubCategoryMgmtPage',
    $urlDomainPath.'jobmgmt/' => 'useJobMgmtPage',
    $urlDomainPath.'companymgmt/' => 'useCompanyMgmtPage',
    $urlDomainPath.'transactionmgmt/' => 'useTransactionMgmtPage',
    $urlDomainPath.'transactiondetail/' => 'useTransactionDetailPage',
    $urlDomainPath.'support/' => 'useSupportPage',
    $urlDomainPath.'reset-password' => 'useResetPasswordPage',
    $urlDomainPath.'usersmgmt/' => 'useUsersMgmtPage',
    $urlDomainPath.'userdetails/' => 'useUserDetailsPage',
    $urlDomainPath.'bookings-overview/' => 'useBookingsOverviewPage',
    $urlDomainPath.'quotes-overview/' => 'useQuotesOverviewPage',
    $urlDomainPath.'directhiremonitoring/' => 'useDirectHireMonitoringPage',
    $urlDomainPath.'adsmanager/' => 'useAdsManagerPage',
    $urlDomainPath.'walletmanagement/' => 'useWalletMgmtPage',
    $urlDomainPath.'adminmanagement/' => 'useAdminMgmtPage',
    $urlDomainPath.'register/' => 'useRegisterAdminPage',
    $urlDomainPath.'login/' => 'useLoginAdminPage',
    $urlDomainPath.'404' => 'use404Page',
    $urlDomainPath.'504' => 'use504Page',
    /*     * General pages
     */

    // $urlDomainPath.'404' => 'useGeneral404Page',
    // $urlDomainPath.'unauthorized' => 'useGeneralUnauthorizedPage',
    $urlDomainPath.'payment_verification' => 'useGeneralPaymentVerificationPage',
];
RouteHelper::loadRoute($serverHandler->GetRequestUri(),$routes);//load all routes with the load route function

function use404()
{
    global $urlDomainPath;
    // Build the 404 path using configured base path
    $path = $urlDomainPath . '404';

    // If headers are not sent yet, use a proper HTTP redirect and exit
    if (!headers_sent()) {
        header("Location: $path", true, 302);
        exit;
    }

    // Fallback: output a minimal HTML page that redirects via meta/JS
    echo '<!doctype html><html><head><meta http-equiv="refresh" content="0;url=' . $path . '" />'
        . '<script>window.location.replace("' . $path . '");</script></head><body>'
        . 'Redirecting to <a href="' . $path . '">404</a></body></html>';
    exit;

}
// standard 404 page
use404();

