<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Support\Settings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ContactController extends Controller
{
    private const SUCCESS = 'Thank you! Your message has been sent.';

    public function store(ContactRequest $request): JsonResponse|RedirectResponse
    {
        abort_unless(Settings::bool('contact_form_enabled'), 404);

        // Bot yang mengisi honeypot menerima respons normal tanpa data tersimpan.
        if (! $request->filled('website')) {
            $message = ContactMessage::create($request->safe(['name', 'email', 'message']) + [
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 497),
            ]);
            $this->notify($message);
        }

        return $request->expectsJson()
            ? response()->json(['message' => self::SUCCESS])
            : redirect()->to(route('home').'#contact')->with('contact_success', self::SUCCESS);
    }

    /** Kegagalan email tidak boleh menggagalkan pesan yang sudah tersimpan. */
    private function notify(ContactMessage $message): void
    {
        $recipient = Settings::get('notification_email');

        if (! $recipient) {
            return;
        }

        try {
            Mail::to($recipient)->send(new ContactMessageReceived($message));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
