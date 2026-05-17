<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceInfoController extends Controller
{
    public function medical()
    {
        return view('services.medical');
    }

    public function safety()
    {
        return view('services.safety');
    }

    public function fast()
    {
        return view('services.fast');
    }
}
