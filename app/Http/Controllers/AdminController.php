<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('Admin_Page.Web_pages.dashboard');
    }

    public function Logout(){
        if(auth()->check()){
            auth()->guard()->logout();
            return redirect()->route('login');
        }
    }
}
