<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('taskeator');
    }

    public function tasker()
    {
        return view('tasker');
    }
}
