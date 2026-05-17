<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Pet;
use App\Models\Accessory;
use App\Models\SupportConversation;
use App\Models\SupportMessage;

class ChatbotController extends Controller
{
    public function handle(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $message = trim($request->input('message'));
        $apiKey = env('GEMINI_API_KEY');
        $apiUrl = env('GEMINI_API_URL');
        $model = env('GEMINI_MODEL', 'gemini-2.5-flash');
        $reply = null;

        // Fetch actual products from shop
        $pets = Pet::where('status', 'available')->take(10)->get(['id', 'name', 'price', 'image', 'breed', 'description'])->toArray();
        $accessories = Accessory::take(10)->get(['id', 'name', 'price', 'image', 'description'])->toArray();

        // Build product catalog text (limit to keep prompt manageable)
        $productCatalog = "DANH SẢN PHẨM TRÊN SHOP:\n\n";
        $productCatalog .= "THÚ CƯNG:\n";
        foreach ($pets as $p) {
            $productCatalog .= "- " . $p['name'] . " (Giá: " . number_format($p['price']) . "đ, Giống: " . ($p['breed'] ?? 'N/A') . ")\n";
        }
        $productCatalog .= "\nPHỤ KIỆN:\n";
        foreach ($accessories as $a) {
            $productCatalog .= "- " . $a['name'] . " (Giá: " . number_format($a['price']) . "đ)\n";
        }
        $productCatalog = trim($productCatalog);

        if ($apiKey && $apiUrl) {
            try {
                if (empty($apiUrl)) {
                    $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
                }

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
                                    'text' => "Bạn là trợ lý chat cho PetShop Pro. BẠN CHỈ CÓ QUYỀN TRẢ LỜI VỀ CÁC SẢN PHẨM CÓ TRÊN SHOP NÀY. Không được nói chuyện về các chủ đề khác.\n\n" . $productCatalog . "\nYÊU CẦU QUAN TRỌNG:\n- Chỉ trả lời câu hỏi về các sản phẩm liệt kê ở trên\n- Nếu khách hỏi về thứ gì đó ngoài sản phẩm, hãy từ chối lịch sự và hướng họ về sản phẩm\n- Trả lời ngắn gọn, thân thiện bằng tiếng Việt\n- Không invented hoặc thêm sản phẩm không có trong danh sách\n\nCâu hỏi: " . $message
                                ]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'maxOutputTokens' => 256,
                        'temperature' => 0.5
                    ]
                ];

                $response = Http::withHeaders($headers)->timeout(30)->post($apiUrl, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                        $reply = $data['candidates'][0]['content']['parts'][0]['text'];
                    } elseif (isset($data['output'][0]['content'][0]['text'])) {
                        $reply = $data['output'][0]['content'][0]['text'];
                    } elseif (isset($data['text'])) {
                        $reply = $data['text'];
                    }
                }
            } catch (\Exception $e) {
                $reply = null;
            }
        }

        if (! $reply) {
            // Fallback: Match products by name or keyword
            $lower = mb_strtolower($message, 'UTF-8');
            $matchedProducts = [];
            
            foreach ($pets as $pet) {
                if (stripos($pet['name'], $message) !== false || stripos($pet['breed'] ?? '', $message) !== false) {
                    $matchedProducts[] = $pet['name'] . ' - ' . number_format($pet['price']) . 'đ';
                }
            }
            foreach ($accessories as $acc) {
                if (stripos($acc['name'], $message) !== false) {
                    $matchedProducts[] = $acc['name'] . ' - ' . number_format($acc['price']) . 'đ';
                }
            }
            
            if (! empty($matchedProducts)) {
                $reply = 'Mình tìm thấy sản phẩm phù hợp: ' . implode(', ', array_slice($matchedProducts, 0, 3));
            } else {
                $reply = 'Xin lỗi, mình chỉ có thể tư vấn về các sản phẩm trong shop. Bạn hỏi về thú cưng, phụ kiện nào cụ thể không?';
            }
        }

        // Format products for response
        $products = [];
        foreach ($pets as $pet) {
            if (isset($pet['id'])) {
                $products[] = [
                    'type' => 'pet',
                    'id' => $pet['id'],
                    'name' => $pet['name'],
                    'price' => $pet['price'],
                    'image' => $pet['image'] ?? '/images/placeholder.png',
                    'breed' => $pet['breed'] ?? ''
                ];
            }
        }
        foreach ($accessories as $acc) {
            if (isset($acc['id'])) {
                $products[] = [
                    'type' => 'accessory',
                    'id' => $acc['id'],
                    'name' => $acc['name'],
                    'price' => $acc['price'],
                    'image' => $acc['image'] ?? '/images/placeholder.png'
                ];
            }
        }

        return response()->json([
            'reply' => $reply,
            'products' => array_slice($products, 0, 5)
        ]);
    }

    public function support(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'conversation_id' => 'nullable|integer|exists:support_conversations,id',
        ]);

        if (!auth()->check()) {
            abort(401);
        }

        $conversation = null;
        if ($request->filled('conversation_id')) {
            $conversation = SupportConversation::where('id', $request->input('conversation_id'))
                ->where('user_id', auth()->id())
                ->first();
        }

        if (! $conversation) {
            $conversation = SupportConversation::create([
                'user_id' => auth()->id(),
                'status' => 'open',
                'last_message' => '',
                'last_sender' => 'user',
            ]);
        }

        $messageText = trim($request->input('message'));

        $message = SupportMessage::create([
            'conversation_id' => $conversation->id,
            'user_id' => auth()->id(),
            'sender' => 'user',
            'message' => $messageText,
        ]);

        $conversation->update([
            'last_message' => $messageText,
            'last_sender' => 'user',
            'status' => 'open',
        ]);

        return response()->json([
            'conversation_id' => $conversation->id,
            'message' => 'Yêu cầu hỗ trợ đã được gửi tới Admin. Admin sẽ phản hồi sớm nhất có thể.',
            'messages' => [
                [
                    'id' => $message->id,
                    'sender' => $message->sender,
                    'message' => $message->message,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                ]
            ],
        ]);
    }

    public function getSupportMessages(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|integer|exists:support_conversations,id',
        ]);

        if (!auth()->check()) {
            abort(401);
        }

        $conversation = SupportConversation::with(['messages.user'])
            ->where('id', $request->input('conversation_id'))
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return response()->json([
            'conversation_id' => $conversation->id,
            'status' => $conversation->status,
            'messages' => $conversation->messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'sender' => $message->sender,
                    'message' => $message->message,
                    'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                ];
            }),
        ]);
    }
}
