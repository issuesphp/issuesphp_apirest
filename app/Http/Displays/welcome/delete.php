<?php

namespace App\Http\Displays;

require __DIR__.'/../../../../bootstrap/app.php';

use App\Http\Controllers\Api\WelcomeController;

use Issues\Display\Format\FormatDisplay;

$jobjectArray = FormatDisplay::getArrayObjectFormat($argv);


$welcome = new WelcomeController();

$welcome->delete($jobjectArray);


