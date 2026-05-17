<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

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

    protected function buildPaymentQrData($order)
    {
        $bank = config('payment.bank', []);
        $amount = $order->total ?? 0;
        $accountNumber = preg_replace('/\D+/', '', $bank['account_number'] ?? '');
        $merchantName = strtoupper(trim($bank['account_holder'] ?? 'SHOP PET'));
        $paymentCode = $order->payment_code ?? '';

        // Build merchant info (tag 26)
        $merchantInfo = $this->emvEncode('00', 'A000000727')
            . $this->emvEncode('01', $accountNumber)
            . $this->emvEncode('02', strtoupper(config('payment.bank.code', 'MB')))
            . $this->emvEncode('03', $merchantName);

        // Build additional data (tag 62)
        $additionalData = $this->emvEncode('01', $paymentCode);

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

    protected function buildPaymentQrUrl($order)
    {
        $data = $this->buildPaymentQrData($order);
        return 'https://api.qrserver.com/v1/create-qr-code/?size=320x320&format=png&data=' . urlencode($data);
    }
}
