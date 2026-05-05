<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
class PageController extends Controller
{
    


public function __construct()
{
    $this->services = Service::where('is_active', true)
        ->orderBy('sort_order')
        ->get();
}

public function index()
{
    return view("index", ['services' => $this->services]);
}

public function about()
{
    return view("about", ['services' => $this->services]);
}

public function contact()
{
    return view("contact", ['services' => $this->services]);
}

}
