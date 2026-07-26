<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => __('Please enter your email address.'),
            'email.email' => __('Please enter a valid email address.'),
        ]);

        $email = strtolower(trim($validated['email']));

        $exists = NewsletterSubscriber::query()->where('email', $email)->exists();

        if (! $exists) {
            NewsletterSubscriber::create([
                'email' => $email,
                'locale' => app()->getLocale(),
                'ip_address' => $request->ip(),
            ]);
        }

        $message = __('Thanks for subscribing! We will keep you updated.');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->to(url()->previous() ?: route('home'))
            ->withFragment('newsletter')
            ->with('newsletter_status', $message);
    }
}
