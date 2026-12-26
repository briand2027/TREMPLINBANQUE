<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SitePage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        $page = SitePage::query()->with('sections')->where('slug', 'contact')->where('is_published', true)->firstOrFail();
        $settings = SiteSetting::query()->where('is_public', true)->pluck('value', 'key')->all();

        return view('pages.contact', compact('page', 'settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return redirect()->route('contact.create')->with('contact_success', 'Merci, votre message a bien été envoyé.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $recipient = SiteSetting::query()->where('key', 'contact_email')->value('value') ?: 'contact@tremplinbanque.test';

        $contactMessage = ContactMessage::query()->create([
            ...$validated,
            'status' => 'new',
            'delivery_status' => 'pending',
            'recipient_email' => $recipient,
        ]);

        if (config('mail.default') === 'log') {
            return redirect()->route('contact.create')->with('contact_saved', 'Votre message est bien enregistré. L’envoi par e-mail sera actif après configuration SMTP.');
        }

        try {
            Mail::send(['html' => 'emails.contact-message', 'text' => 'emails.contact-message-text'], ['contactMessage' => $contactMessage], function ($message) use ($recipient, $contactMessage): void {
                $message->to($recipient)
                    ->replyTo($contactMessage->email, $contactMessage->name)
                    ->subject('Contact Tremplin Banque : '.$contactMessage->subject);
            });

            $contactMessage->forceFill([
                'delivery_status' => 'sent',
                'delivered_at' => now(),
                'delivery_attempts' => 1,
            ])->save();

            return redirect()->route('contact.create')->with('contact_success', 'Merci, votre message a bien été envoyé.');
        } catch (Throwable $exception) {
            report($exception);
            $contactMessage->forceFill([
                'delivery_status' => 'failed',
                'delivery_attempts' => 1,
                'delivery_error' => 'Échec de livraison par le service e-mail configuré.',
            ])->save();

            return redirect()->route('contact.create')->with('contact_saved', 'Votre message est enregistré, mais l’envoi par e-mail a échoué. Vérifiez la configuration SMTP.');
        }
    }
}
