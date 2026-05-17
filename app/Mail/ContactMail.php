<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $subject = 'Tin nhắn liên hệ từ PetSHOP PRO';
        if (!empty($this->data['subject'])) {
            $subject = 'Liên hệ: ' . $this->data['subject'];
        }

        return $this->subject($subject)
                    ->view('emails.contact')
                    ->with(['data' => $this->data]);
    }
}
