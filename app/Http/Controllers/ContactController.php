<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email',
            'message' => 'required|string|max:255',
        ]);

        $waNumber = '6283866722623';
        $text = urlencode("Nama: {$validated['name']}\nEmail: {$validated['email']}\nPesan: {$validated['message']}");
        $waUrl = "https://wa.me/{$waNumber}?text={$text}";

        return redirect()->away($waUrl);
    }
}
