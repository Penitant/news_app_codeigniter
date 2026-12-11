<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('layouts/plain_header')
             . view('pages/login')
             . view('layouts/plain_footer');
    }

    public function signup()
    {
        return view('layouts/plain_header')
             . view('pages/signup')
             . view('layouts/plain_footer');
    }
}
