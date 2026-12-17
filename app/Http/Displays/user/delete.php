<?php

namespace App\Http\Displays;

require __DIR__.'/../../../../bootstrap/app.php';

use App\Http\Controllers\Api\UserController;

use Issues\Display\Format\FormatDisplay;

$jobjectArray = FormatDisplay::getArrayObjectFormat($argv);


$welcome = new UserController();

$welcome->delete($jobjectArray);


