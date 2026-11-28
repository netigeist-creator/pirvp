<?php

declare(strict_types=1);

// websrv-error-log
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', '/workspace/error.log');

// comment out the following two lines when deployed to production
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'dev');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
