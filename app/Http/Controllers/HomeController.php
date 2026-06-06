<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function landing()
    {
        $featured = Product::featured()->with('category')->take(6)->get();
        return view('landing', compact('featured'));
    }

    public function index()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Kirim email
        \Mail::raw(
            "Pesan dari: {$validated['name']}\nEmail: {$validated['email']}\n\nPesan:\n{$validated['message']}",
            function($mail) use ($validated) {
                $mail->to('hello@moku.id')
                    ->subject("Pesan Kontak dari {$validated['name']}");
            }
        );

        return redirect()->route('contact')
            ->with('success', 'Pesan berhasil dikirim! Kami akan segera menghubungi kamu.');
    }
}