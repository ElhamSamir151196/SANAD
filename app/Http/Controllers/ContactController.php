<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        $role = 'guest'; // 

        Mail::to('elham.samir.cairo@gmail.com') 
            ->send(new ContactFormMail(
                senderName: $request->name,
                senderEmail: $request->email,
                mailSubject: $request->subject,
                messageBody: $request->message,
                role: $role
            ));
        

        return redirect()->route('login')->with('success', 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');
    }
}