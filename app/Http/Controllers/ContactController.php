<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        if (! $request->isSpam()) {
            $message = ContactMessage::create($request->validated());

            // El mensaje ya está guardado en el panel: un fallo de correo no debe perderlo.
            try {
                if ($to = Setting::get('notification_email', Setting::get('email'))) {
                    Mail::to($to)->send(new ContactMessageReceived($message));
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect()->to(route('home').'#contact')->with('contact_sent', true);
    }
}
