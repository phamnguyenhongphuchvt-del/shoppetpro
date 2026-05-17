<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class OrderMail extends Mailable
{
    public $data;

    // ✅ Nhận data từ Controller
    public function __construct($data)
    {
        $this->data = $data;
    }

    // ✅ Tiêu đề mail
    public function build()
    {
        return $this->subject('Xác nhận đơn hàng - Shop Pet 🐾')
                    ->view('emails.order');
    }
}