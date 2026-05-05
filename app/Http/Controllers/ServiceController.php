<?php

namespace App\Http\Controllers;

use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        return view('services', compact('services'));
    }

public function show(string $slug)
{
    // dd($slug);
    $singleservice = Service::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $mainservices = Service::where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    return view('service-details', compact('singleservice', 'mainservices'));
}
}
