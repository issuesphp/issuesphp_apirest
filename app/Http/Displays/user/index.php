<?php

namespace App\Http\Displays;

require __DIR__.'/../../../../bootstrap/app.php';

use App\Http\Controllers\Api\UserController;


$welcome = new UserController();

$welcome->index();


