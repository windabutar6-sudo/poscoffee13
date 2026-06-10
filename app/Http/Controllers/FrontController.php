<?php

namespace App\Http\Controllers;

use App\Models\menu;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index() {


    $categories = \App\Models\Category::all();
    $menus = menu::all();

    return view('welcome', compact('categories', 'menus'));

    }
}