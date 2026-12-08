<?php
declare(strict_types=1);

use Cake\Cache\Cache;
use Cake\Core\Configure;
use Cake\Error\Debug\TextFormatter;

require dirname(__DIR__) . '/vendor/autoload.php';

if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}
define('ROOT', dirname(__DIR__));
define('APP_DIR', 'src');
define('TEST_APP', ROOT . DS . 'tests' . DS . 'test_app' . DS);
define('APP', TEST_APP . 'src' . DS);
define('CONFIG', TEST_APP . 'config' . DS);
define('WWW_ROOT', TEST_APP . 'webroot' . DS);
define('TMP', sys_get_temp_dir() . DS . 'request-validation' . DS);
define('LOGS', TMP . 'logs' . DS);
define('CACHE', TMP . 'cache' . DS);
define('CAKE_CORE_INCLUDE_PATH', ROOT . DS . 'vendor' . DS . 'cakephp' . DS . 'cakephp');
define('CORE_PATH', CAKE_CORE_INCLUDE_PATH . DS);
define('CAKE', CORE_PATH . 'src' . DS);

require CORE_PATH . 'config' . DS . 'bootstrap.php';
require CAKE . 'functions.php';

Configure::write('debug', true);
Configure::write('App', [
    'namespace' => 'TestApp',
    'encoding' => 'UTF-8',
    'base' => false,
    'baseUrl' => false,
    'dir' => APP_DIR,
    'webroot' => 'webroot',
    'wwwRoot' => WWW_ROOT,
    'fullBaseUrl' => 'http://localhost',
    'paths' => [
        'plugins' => [],
        'templates' => [TEST_APP . 'templates' . DS],
        'locales' => [],
    ],
]);

Cache::setConfig([
    '_cake_translations_' => [
        'engine' => 'Array',
    ],
]);

Configure::write('Debugger.exportFormatter', TextFormatter::class);
