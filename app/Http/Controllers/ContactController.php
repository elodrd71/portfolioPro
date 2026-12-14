<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(ContactRequest $request)
    {
        $contact = ContactMessage::create([
            ...$request->safe()->only(['name', 'email', 'message']),
            'ip_address' => $request->ip(),
        ]);

        try {
            Mail::to(config('mail.from.address'))
                ->send(new ContactMessageReceived($contact));
        } catch (\Throwable $e) {
            Log::error('Envoi du mail de contact échoué : ' . $e->getMessage());
        }

        return redirect()->route('contact.create')
            ->with('success', 'Merci ! Votre message a bien été envoyé.');
    }
}