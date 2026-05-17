<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $message = $this->subject('Thông tin đơn hàng #' . $this->order->id)
                        ->view('emails.order');

        foreach ($this->resolveItemAttachments() as $attachment) {
            $message->attach($attachment['path'], [
                'as' => $attachment['name'],
                'mime' => $attachment['mime'],
            ]);
        }

        return $message;
    }

    protected function resolveItemAttachments(): array
    {
        $attachments = [];

        $items = $this->order->items;
        if (!is_array($items)) {
            return $attachments;
        }

        foreach ($items as $item) {
            $image = $item['image'] ?? null;
            if (empty($image)) {
                continue;
            }

            $path = $this->resolveImagePath($image);
            if (!$path || !file_exists($path)) {
                continue;
            }

            $attachments[] = [
                'path' => $path,
                'name' => basename($path),
                'mime' => mime_content_type($path) ?: 'application/octet-stream',
            ];
        }

        return $attachments;
    }

    protected function resolveImagePath(string $image): ?string
    {
        if (preg_match('/^https?:\/\//', $image) || preg_match('/^data:/', $image)) {
            return null;
        }

        $image = str_replace('\\', '/', $image);

        if (str_starts_with($image, 'storage/')) {
            return storage_path('app/public/' . substr($image, strlen('storage/')));
        }

        if (str_starts_with($image, '/storage/')) {
            return storage_path('app/public/' . substr($image, strlen('/storage/')));
        }

        if (str_starts_with($image, '/')) {
            return public_path(ltrim($image, '/'));
        }

        return public_path($image);
    }
}
