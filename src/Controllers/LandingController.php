<?php

namespace App\Controllers;

class LandingController extends BaseController
{
    public function index()
    {
        $this->render('landing');
    }
}
