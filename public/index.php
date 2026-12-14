<?php

$ds = DIRECTORY_SEPARATOR;

require __DIR__ . $ds . '..' . $ds . 'vendor' . $ds . 'autoload.php';

$config = require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'config' . $ds . 'config.php';
require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'config' . $ds . 'services.php';
require __DIR__ . $ds . '..' . $ds . 'app' . $ds . 'config' . $ds . 'routes.php';

Flight::start();
?>