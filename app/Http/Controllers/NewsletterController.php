<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
            ],
        ]);

        NewsletterSubscriber::updateOrCreate(
            [
                'email' => $validated['email'],
            ],
            [
                'is_subscribed' => true,
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
                'unsubscribe_token' => Str::random(64),
            ]
        );

        return back()->with(
            'newsletter_success',
            'Thank you for subscribing!'
        );
    }
}