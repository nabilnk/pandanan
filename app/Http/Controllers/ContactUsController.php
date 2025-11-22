<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactUsMail;

class ContactUsController extends Controller
{
    /**
     * Menampilkan formulir kontak.
     * @return \Illuminate\View\View
     */
    public function showForm()
    {
        return view('landing.contact-us');
    }

    /**
     * Memproses pengiriman email ke admin.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendEmail(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // 2. Persiapan Data
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'body' => $request->body,
        ];

        try {
            // 3. Pengiriman Email ke Admin
            Mail::to(env('ADMIN_EMAIL', 'default_admin@mail.com')) 
                ->send(new ContactUsMail($data));

            // 4. Redirect dengan Pesan Sukses
            return back()->with('success', 'Pesan Anda berhasil terkirim. Kami akan segera merespons.');

        } catch (\Exception $e) {
            throw $e; 
        }
    }
}