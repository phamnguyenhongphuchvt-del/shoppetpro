<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\SuccessMail;

class MailController extends Controller
{
    public function send()
    {
        Mail::to('receiver@gmail.com')->send(new SuccessMail());

        return "Email đã được gửi thành công!";
    }
}