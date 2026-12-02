<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min'      => 'Pesan terlalu singkat, minimal 10 karakter.',
        ]);

        $destination = config('services.contact.email', 'contact@thenicepark.example');

        try {
            Mail::to($destination)->send(new ContactFormMail(
                senderName: $validated['name'],
                senderEmail: $validated['email'],
                subject: $validated['subject'],
                messageBody: $validated['message'],
            ));

            return redirect()->route('contact')
                ->with('success', 'Pesan Anda berhasil dikirim! Kami akan membalas secepatnya.');
        } catch (\Exception $e) {
            report($e);

            return redirect()->route('contact')
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi atau hubungi kami melalui WhatsApp.');
        }
    }
}
