<?php

namespace App\Http\Controllers\Site;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreNewsletterSubscriptionRequest;
use App\Models\ContactMessage;
use App\Models\User;
use App\Notifications\ContactMessageReceivedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class NewsletterSubscriptionController extends Controller
{
    public function store(StoreNewsletterSubscriptionRequest $request): RedirectResponse
    {
        $email = (string) $request->validated('email');

        $message = ContactMessage::query()->create([
            'name' => 'Newsletter subscriber',
            'email' => $email,
            'interest' => 'Newsletter',
            'message' => 'Please add this email to the ME2 Foundation newsletter list.',
            'status' => ContactMessage::STATUS_NEW,
            'ip_address' => $request->ip(),
        ]);

        $admins = User::query()->where('role', UserRole::Admin)->get();

        if ($admins->isNotEmpty()) {
            Notification::send($admins, new ContactMessageReceivedNotification($message));
        }

        return back()->with('status', 'You are subscribed. Thank you for staying connected with ME2 Foundation.');
    }
}
