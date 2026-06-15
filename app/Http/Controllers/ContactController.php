<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // 1. Validasi data yang dikirim dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // 2. Berhasil! Kembalikan ke halaman portfolio dengan status sukses
        return back()->with('success', 'Pesan Anda berhasil terkirim!');
    }
}