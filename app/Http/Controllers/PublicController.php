<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class PublicController extends Controller
{
    public function home() {
        return view('home');
    }

    public function contact() {
        return view('contact');
    }

    public function submit(Request $request) {
        
        $data = $request->all();

        Mail::to('admin@mailblog.it')->send(new ContactMail($data));

        return redirect()->route('home');
    }
}
