<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $recipient = env('CONTACT_EMAIL', 'phucw2@gmail.com');
        $copyToGmail = env('MAIL_USERNAME');

        // Send email with submitted data
        try {
            $mail = Mail::to($recipient);

            if ($copyToGmail && $copyToGmail !== $recipient) {
                $mail = $mail->cc($copyToGmail);
            }

            $mail->send(new ContactMail($data));
        } catch (\Exception $e) {
            logger()->error('Contact form mail failed: '.$e->getMessage());
            return redirect()->route('contact')->with('error', 'Có lỗi khi gửi mail. Vui lòng thử lại sau.');
        }

        return redirect()->route('contact')->with('message', 'Cảm ơn bạn! Tin nhắn đã được gửi.');
    }
}
