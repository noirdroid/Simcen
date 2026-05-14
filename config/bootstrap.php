<?php
declare(strict_types=1);

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Core\Configure\Engine\PhpConfig;
use Cake\Datasource\ConnectionManager;
use Cake\Error\ErrorTrap;
use Cake\Error\ExceptionTrap;
use Cake\Http\ServerRequest;
use Cake\I18n\I18n;
use Cake\Log\Log;
use Cake\Mailer\TransportFactory;
use Cake\Utility\Security;

if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    trigger_error('SimCen requiere PHP 8.1 o superior.', E_USER_ERROR);
}

if (!extension_loaded('intl')) {
    trigger_error('Debe habilitar la extension intl para usar SimCen.', E_USER_ERROR);
}

if (!extension_loaded('mbstring')) {
    trigger_error('Debe habilitar la extension mbstring para usar SimCen.', E_USER_ERROR);
}

require __DIR__ . '/paths.php';
require CORE_PATH . 'config' . DS . 'bootstrap.php';

try {
    Configure::config('default', new PhpConfig());
    Configure::load('app', 'default', false);
    if (is_file(CONFIG . 'app_local.php')) {
        Configure::load('app_local', 'default');
    }
} catch (\Throwable $e) {
    exit($e->getMessage() . "\n");
}

if (Configure::read('debug')) {
    Configure::write('Cache._cake_model_.duration', '+2 minutes');
    Configure::write('Cache._cake_core_.duration', '+2 minutes');
}

date_default_timezone_set((string)Configure::read('App.defaultTimezone', 'America/Havana'));
mb_internal_encoding((string)Configure::read('App.encoding'));
ini_set('intl.default_locale', (string)Configure::read('App.defaultLocale'));
I18n::setLocale((string)Configure::read('App.defaultLocale'));

$isCli = PHP_SAPI === 'cli';
if ($isCli) {
    (new ErrorTrap(Configure::read('Error')))->register();
    (new ExceptionTrap(Configure::read('Error')))->register();
    require __DIR__ . '/bootstrap_cli.php';
} else {
    (new ErrorTrap(Configure::read('Error')))->register();
    (new ExceptionTrap(Configure::read('Error')))->register();
}

if (!Configure::read('App.fullBaseUrl')) {
    $scheme = env('HTTPS') ? 'https' : 'http';
    $httpHost = env('HTTP_HOST');
    if ($httpHost) {
        Configure::write('App.fullBaseUrl', $scheme . '://' . $httpHost);
    }
}

Cache::setConfig(Configure::consume('Cache'));
ConnectionManager::setConfig(Configure::consume('Datasources'));
TransportFactory::setConfig(Configure::consume('EmailTransport'));
Log::setConfig(Configure::consume('Log'));
Security::setSalt((string)Configure::consume('Security.salt'));

ServerRequest::addDetector('mobile', function ($request) {
    $detector = new \Detection\MobileDetect();
    return $detector->isMobile();
});

ServerRequest::addDetector('tablet', function ($request) {
    $detector = new \Detection\MobileDetect();
    return $detector->isTablet();
});

Configure::write('CakePdf', [
    'engine' => [
        'className' => 'CakePdf.WkHtmlToPdf',
        'binary' => env('WKHTMLTOPDF_BINARY', 'C:\\Progra~1\\wkhtmltopdf\\bin\\wkhtmltopdf.exe'),
        'options' => [
            'print-media-type' => false,
            'outline' => true,
            'dpi' => 96,
        ],
    ],
    'download' => true,
]);
