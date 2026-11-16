<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterCampaignMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class AdminNewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(25);
        $activeCount = NewsletterSubscriber::confirmedActive()->count();
        $pendingCount = NewsletterSubscriber::whereNull('confirmed_at')
            ->whereNotNull('confirmation_token_hash')
            ->count();

        return view('dashboard.newsletter', compact('subscribers', 'activeCount', 'pendingCount'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:180',
            'body' => 'required|string|min:10|max:20000',
        ]);
        $sentCount = 0;

        NewsletterSubscriber::confirmedActive()
            ->orderBy('id')
            ->chunkById(100, function ($subscribers) use ($data, &$sentCount) {
                foreach ($subscribers as $subscriber) {
                    $unsubscribeUrl = URL::signedRoute('newsletter.unsubscribe.prompt', [
                        'subscriber' => $subscriber->id,
                    ]);

                    Mail::to($subscriber->email)->send(new NewsletterCampaignMail(
                        $data['subject'],
                        $data['body'],
                        $subscriber,
                        $unsubscribeUrl,
                    ));
                    $sentCount++;
                }
            });

        return back()->with('success', __('Newsletter sent to :count confirmed subscribers.', ['count' => $sentCount]));
    }
}
