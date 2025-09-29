<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class Homecontroller extends Controller
{
    public function showContactForm()
    {
        return view('contact');
    }

    public function submitContactForm(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'description' => 'required|string|max:2000',
        ]);

        $toEmail = 'static@email.com'; // Change to your static email

        try {
            Mail::raw(
                "Contact Form Submission\n\n" .
                "Name: {$validated['full_name']}\n" .
                "Phone: {$validated['phone']}\n" .
                "Email: {$validated['email']}\n" .
                "Description: {$validated['description']}",
                function ($message) use ($toEmail) {
                    $message->to($toEmail)
                        ->subject('New Contact Form Submission');
                }
            );
            return redirect()->route('contact.form')->with('success', 'Your message has been sent!');
        } catch (\Exception $e) {
            Log::error('Contact form email failed: ' . $e->getMessage());
            return redirect()->route('contact.form')->withErrors(['error' => 'Failed to send your message. Please try again later.']);
        }
    }
}
