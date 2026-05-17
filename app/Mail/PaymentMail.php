<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;

class PaymentMail extends Mailable
{
    public $order;
    public $paymentCode;
    public $bankInfo;
    public $qrUrl;

    /**
     * Create a new message instance.
     */
    public function __construct($order, $paymentCode)
    {
        $this->order = $order;
        $this->paymentCode = $paymentCode;
        $this->bankInfo = config('payment.bank');
        $this->qrUrl = $this->buildPaymentQrUrl();
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        $message = $this->subject('Thông báo thanh toán - Shop Pet 🐾')
                        ->view('emails.payment')
                        ->with([
                            'order' => $this->order,
                            'paymentCode' => $this->paymentCode,
                            'bankInfo' => $this->bankInfo,
                            'qrUrl' => $this->qrUrl,
                        ]);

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
            if (! $path || ! file_exists($path)) {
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

    protected function emvEncode(string $id, string $value): string
    {
        return sprintf('%02s%02d%s', $id, strlen($value), $value);
    }

    protected function emvBuildTemplate(string $id, array $items): string
    {
        $value = '';
        foreach ($items as $subId => $subValue) {
            $value .= $this->emvEncode($subId, $subValue);
        }
        return $this->emvEncode($id, $value);
    }

    protected function crc16(string $data): string
    {
        $crc = 0xFFFF;
        $bytes = array_map('ord', str_split($data));

        foreach ($bytes as $byte) {
            $crc ^= ($byte << 8);
            for ($i = 0; $i < 8; $i++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(sprintf('%04X', $crc));
    }

    protected function buildPaymentQrData(): string
    {
        $amount = $this->order->total ?? 0;
        $accountNumber = preg_replace('/\D+/', '', $this->bankInfo['account_number'] ?? '');
        $merchantName = strtoupper(trim($this->bankInfo['account_holder'] ?? 'SHOP PET'));

        // Build merchant info (tag 26)
        $merchantInfo = $this->emvEncode('00', 'A000000727')
            . $this->emvEncode('01', $accountNumber)
            . $this->emvEncode('02', strtoupper(config('payment.bank.code', 'MB')))
            . $this->emvEncode('03', $merchantName);

        // Build additional data (tag 62)
        $additionalData = $this->emvEncode('01', $this->paymentCode ?? '');

        // Main payload without CRC
        $payload = $this->emvEncode('00', '01')
            . $this->emvEncode('01', '11')
            . $this->emvEncode('26', $merchantInfo)
            . $this->emvEncode('52', '0000')
            . $this->emvEncode('53', '704')
            . $this->emvEncode('54', number_format($amount, 2, '.', ''))
            . $this->emvEncode('58', 'VN')
            . $this->emvEncode('59', $merchantName)
            . $this->emvEncode('62', $additionalData);

        // Calculate CRC on payload + CRC tag+length
        $crcInput = $payload . '6304';
        $crc = strtoupper($this->crc16($crcInput));

        return $payload . '6304' . $crc;
    }

    protected function buildPaymentQrUrl(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=320x320&format=png&data=' . urlencode($this->buildPaymentQrData());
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
