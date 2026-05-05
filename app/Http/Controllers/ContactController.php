<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Models\SiteSettings;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Log;;

class ContactController extends Controller
{

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:120',
            'email'        => 'required|email|max:150',
            'phone'        => 'required|string|max:30',
            'company'      => 'nullable|string|max:120',
            'subject'      => 'required|string|max:150',
            'location'     => 'required|string|max:150',
            'message_body' => 'required|string|max:5000',
            'consent'      => 'required|accepted',
        ]);

        Mail::to('info@gngfinance.com')
            ->send(new ContactMessageMail($validated));

        return redirect()
            ->back()
            ->with('success', 'Your enquiry has been submitted successfully. Our team will respond shortly.');
    }
}
