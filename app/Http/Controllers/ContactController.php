<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'message' => 'nullable|string',
        ]);

        // Store message in database
        $contact = ContactMessage::create($request->all());

        // Send email to admin
        Mail::to('James@serenebydesign.co.uk')->send(new ContactMessageMail($contact));

        // Return success
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Message sent successfully!']);
        }

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
