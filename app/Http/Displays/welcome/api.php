<?php

namespace App\Http\Displays;

require __DIR__.'/../../../../bootstrap/app.php';

use App\Http\Controllers\Api\WelcomeController;


$welcome = new WelcomeController();

$welcome->api();


