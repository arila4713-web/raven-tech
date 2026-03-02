<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kontak;

class ContactController extends Controller
{

    public function index()
    {
        return view('contact');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Kontak::create($validatedData);

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
