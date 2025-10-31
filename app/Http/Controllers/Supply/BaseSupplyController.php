<?php

namespace App\Http\Controllers\Supply;

use App\Http\Controllers\Controller;

class BaseSupplyController extends Controller
{
    public function __construct()
    {
        view()->share('layout', 'layouts.supply');
    }
}
