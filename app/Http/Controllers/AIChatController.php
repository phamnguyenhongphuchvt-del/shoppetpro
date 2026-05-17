<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\Accessory;
use App\Models\Service;
use Illuminate\Support\Facades\Http;

class AIChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate(['message' => 'required|string']);
        $message = $request->input('message');

        $pets = Pet::where('status', 'available')->take(5)->get(['id', 'name', 'price', 'image'])->toArray();
        $accessories = Accessory::take(5)->get(['id', 'name', 'price', 'image'])->toArray();
        $services = Service::take(5)->get(['id', 'title', 'price', 'image'])->map(function ($service) {
            return [
                'id' => $service->id,
                'name' => $service->title,
                'price' => $service->price,
                'image' => $service->image,
                'type' => 'service',
            ];
        })->toArray();

        $products = array_merge($pets, $accessories, $services);

        $contextLines = [];
        foreach ($products as $p) {
            $name = $p['name'] ?? ($p['title'] ?? '');
            $price = $p['price'] ?? '';
            $contextLines[] = "$name - Giá: $price";
        }
        $contextText = implode("\n", $contextLines);

        $reply = null;

        $apiKey = env('GEMINI_API_KEY');
        $model = env('GEMINI_MODEL', 'gemini-2.5-flash');
        $apiUrl = env('GEMINI_API_URL', "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent");

        if ($apiKey && $apiUrl) {
            try {
                $isGoogleGemini = str_contains($apiUrl, 'generativelanguage.googleapis.com');
                $hasKeyParam = str_contains($apiUrl, 'key=');

                if ($isGoogleGemini && ! $hasKeyParam) {
                    $apiUrl .= (str_contains($apiUrl, '?') ? '&' : '?') . 'key=' . urlencode($apiKey);
                }

                $headers = [
                    'Content-Type' => 'application/json',
                ];

                if (! $isGoogleGemini) {
                    $headers['Authorization'] = 'Bearer ' . $apiKey;
                }

                $payload = [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $message . "\n\nContext:\n" . $contextText
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'maxOutputTokens' => 256,
                        'temperature' => 0.7
                    ]
                ];

                $res = Http::withHeaders($headers)->post($apiUrl, $payload);

                if ($res->ok()) {
                    $body = $res->json();
                    // Try common response shapes
                    if (isset($body['output'][0]['content'][0]['text'])) {
                        $reply = $body['output'][0]['content'][0]['text'];
                    } elseif (isset($body['candidates'][0]['content'][0]['parts'][0]['text'])) {
                        $reply = $body['candidates'][0]['content'][0]['parts'][0]['text'];
                    } elseif (isset($body['candidates'][0]['content'][0]['text'])) {
                        $reply = $body['candidates'][0]['content'][0]['text'];
                    } elseif (isset($body['text'])) {
                        $reply = $body['text'];
                    } else {
                        $reply = $res->body();
                    }
                }
            } catch (\Exception $e) {
                // ignore and fallback
                $reply = null;
            }
        }

        if (! $reply) {
            // Fallback: simple keyword matching from local products
            $matches = [];
            $lower = mb_strtolower($message);
            foreach ($products as $p) {
                $n = mb_strtolower($p['name'] ?? ($p['title'] ?? ''));
                if ($n && (strpos($n, $lower) !== false || strpos($lower, $n) !== false)) {
                    $matches[] = $p;
                }
            }
            if (count($matches) > 0) {
                $reply = 'Mình tìm thấy một số sản phẩm phù hợp:';
            } else {
                $reply = 'Xin lỗi, mình chưa tìm thấy sản phẩm phù hợp. Bạn có thể mô tả rõ hơn (ví dụ: loại, kích thước, giá)?';
            }
        }

        return response()->json([
            'reply' => $reply,
            'products' => array_values($products),
        ]);
    }
}
