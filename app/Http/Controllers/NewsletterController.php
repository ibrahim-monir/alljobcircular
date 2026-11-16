<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterConfirmationMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email:rfc|max:254',
            'consent' => 'accepted',
        ]);
        $email = Str::lower(trim($data['email']));
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email]);

        if ($subscriber->exists && $subscriber->is_active && $subscriber->confirmed_at) {
            return redirect()->route('newsletter.pending')
                ->with('success', __('This email is already subscribed.'));
        }

        $token = Str::random(64);
        $subscriber->fill([
            'is_active' => false,
            'subscribed_at' => now(),
            'confirmed_at' => null,
            'confirmation_token_hash' => hash('sha256', $token),
            'confirmation_expires_at' => now()->addDay(),
            'unsubscribed_at' => null,
        ])->save();

        $confirmationUrl = route('newsletter.confirm', ['token' => $token]);
        Mail::to($subscriber->email)->send(new NewsletterConfirmationMail($confirmationUrl));

        return redirect()->route('newsletter.pending')
            ->with('success', __('Check your email to confirm the newsletter subscription.'));
    }

    public function confirm(string $token)
    {
        $subscriber = NewsletterSubscriber::where('confirmation_token_hash', hash('sha256', $token))
            ->whereNull('confirmed_at')
            ->where('confirmation_expires_at', '>', now())
            ->firstOrFail();

        $subscriber->update([
            'is_active' => true,
            'confirmed_at' => now(),
            'confirmation_token_hash' => null,
            'confirmation_expires_at' => null,
        ]);

        return redirect()->route('newsletter.confirmed');
    }

    public function unsubscribePrompt(NewsletterSubscriber $subscriber)
    {
        abort_unless($subscriber->is_active && $subscriber->confirmed_at, 404);

        return view('newsletter.unsubscribe', compact('subscriber'));
    }

    public function unsubscribe(Request $request, NewsletterSubscriber $subscriber)
    {
        abort_unless($subscriber->is_active && $subscriber->confirmed_at, 404);
        $subscriber->update([
            'is_active' => false,
            'unsubscribed_at' => now(),
        ]);

        return redirect()->route('newsletter.unsubscribed');
    }
}
