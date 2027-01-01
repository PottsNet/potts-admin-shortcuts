<?php
declare(strict_types=1);

if ($argc !== 3) {
    throw new RuntimeException('Usage: php module-load.php /path/to/vendor/autoload.php /path/to/module.php');
}
require $argv[1];
error_reporting(E_ALL);
set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
try {
    $module = require $argv[2];
    if (!$module instanceof \Fisharebest\Webtrees\Module\ModuleCustomInterface) {
        throw new RuntimeException('Entry point did not return a webtrees custom module');
    }
    echo 'MODULE LOADED: ', $module->customModuleVersion(), PHP_EOL;
} finally {
    restore_error_handler();
}
