<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RemovedItemsNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $removedItems;
    public $userName;

    public function __construct(array $removedItems, string $userName = 'Khách hàng')
    {
        $this->removedItems = $removedItems;
        $this->userName = $userName;
    }

    public function build()
    {
        return $this->subject('Thông báo: Sản phẩm trong giỏ hàng không còn khả dụng')
                    ->view('emails.removed-items')
                    ->with([
                        'removedItems' => $this->removedItems,
                        'userName' => $this->userName
                    ]);
    }
}
