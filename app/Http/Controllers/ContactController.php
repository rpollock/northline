<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact', ['business' => config('business')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['prohibited'],
        ]);

        $message = ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'subject' => $data['subject'] ?: 'Website enquiry',
            'message' => $data['message'],
            'status' => 'new',
        ]);

        try {
            Mail::raw(
                "From: {$message->name} <{$message->email}>\n\n{$message->message}",
                fn ($mail) => $mail
                    ->to(config('business.email'))
                    ->replyTo($message->email, $message->name)
                    ->subject('Contact form: '.$message->subject)
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('contact')
            ->with('status', 'Thanks — your message has been sent. We reply '.config('business.reply_time').'.');
    }
}
