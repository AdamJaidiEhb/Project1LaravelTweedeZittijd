<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact.form');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($data);

        // Mail naar admin
        Mail::raw($data['message'], function($message) use ($data){
            $message->to('admin@ehb.be')
                    ->subject('Nieuw contactbericht van ' . $data['name'])
                    ->replyTo($data['email']);        });

        return back()->with('status', 'Bericht verzonden!');
    }
}
