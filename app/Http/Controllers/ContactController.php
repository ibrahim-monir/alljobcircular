<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:160',
            'message' => 'required|string|min:10|max:5000',
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')->with('success', __('Your message has been sent.'));
    }
}
