<?php
require 'vendor/autoload.php';
require 'app/controllers/employee_controller.php';

use Jenssegers\Blade\Blade;

$blade = new Blade('app/views', 'cache');

$response = handleEmployeeRequest();

echo $blade->render($response['view'], $response['data']);