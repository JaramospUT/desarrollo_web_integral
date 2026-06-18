<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\WelcomeController;

class HijoController extends WelcomeController
{
    public function inicio() {
        $msg = $this->herencia();
        exit($msg);
    }

}
