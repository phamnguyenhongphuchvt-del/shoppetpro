<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

// no mailable class used: send a simple HTML email with registration details

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('start_date', 'asc')->get();
        return view('events.index', compact('events'));
    }

    public function registerForm($id)
    {
        $event = Event::findOrFail($id);
        return view('events.register', compact('event'));
    }

    public function register(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $messages = [
            'email.ends_with' => 'Vui lòng nhập địa chỉ Gmail (ví dụ: yourname@gmail.com).',
        ];

        // Normalize email to lowercase and trim to avoid case-sensitivity validation issues
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|ends_with:@gmail.com|max:255',
            'phone' => 'nullable|string|max:50',
            'note' => 'nullable|string|max:1000',
        ], $messages);

        $adminEmail = config('mail.from.address') ?? env('MAIL_FROM_ADDRESS', 'admin@example.com');
        $fromName = config('mail.from.name') ?? config('app.name');

        // Prepare email bodies
        $adminBody = view('emails.event_registration_plain', ['event' => $event, 'data' => $data])->render();
        $userBody = view('emails.event_registration_user', ['event' => $event, 'data' => $data])->render();

        // Send to admin
        Mail::html($adminBody, function ($message) use ($adminEmail, $event, $fromName) {
            $message->to($adminEmail)
                ->subject("Đăng ký tham gia: " . $event->title)
                ->from(config('mail.from.address'), $fromName);
        });

        // Send confirmation to user
        Mail::html($userBody, function ($message) use ($data, $event, $fromName) {
            $message->to($data['email'])
                ->subject("[Xác nhận] Đăng ký tham gia: " . $event->title)
                ->from(config('mail.from.address'), $fromName);
        });

        return redirect()->route('events.register', $event->id)->with('message', 'Cảm ơn! Đăng ký của bạn đã được gửi.');
    }
}
