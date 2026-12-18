<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('landing/index', [
            'title' => 'IBMS - Integrated Business Management System'
        ]);
    }
}
