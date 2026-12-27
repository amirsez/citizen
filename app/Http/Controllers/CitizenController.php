<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CitizenController extends Controller
{
    public function admin(){
        // dd();
        return view("admin.admin");
    }
}
