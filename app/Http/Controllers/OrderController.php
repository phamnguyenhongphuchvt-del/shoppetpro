<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\OrderMail;
use App\Mail\PaymentMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Generate a unique payment code
     */
    private function generatePaymentCode()
    {
        $prefix = config('payment.prefix', 'PAY');
        $timestamp = now()->format('YmdHis');
        $random = strtoupper(substr(uniqid(), -4));
        return $prefix . $timestamp . $random;
    }

    public function checkout(Request $request)
    {
        // 1. Lấy dữ liệu từ Form khách hàng vừa nhập
        $customerInfo = [
            'name'    => $request->input('name'),
            'email'   => $request->input('email'),
            'phone'   => $request->input('phone'),
            'address' => $request->input('address') . ', ' . $request->input('city'),
            'note'    => $request->input('note'),
        ];

        // 2. Lấy dữ liệu giỏ hàng thực tế (Giả sử bạn lưu trong Session)
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        // 3. Tạo mã thanh toán duy nhất
        $paymentCode = $this->generatePaymentCode();

        // 4. Gom tất cả vào mảng data để gửi cho OrderMail
        $data = array_merge($customerInfo, [
            'cart'  => $cart,
            'total' => $total
        ]);

        // 5. Lưu vào Database thông qua Model Order đã tạo
        try {
            $order = Order::create([
                'name'    => $customerInfo['name'],
                'email'   => $customerInfo['email'],
                'phone'   => $customerInfo['phone'],
                'address' => $customerInfo['address'],
                'items'   => $cart,
                'total'   => $total,
                'status'  => 'pending',
                'payment_status' => 'pending',
                'payment_code' => $paymentCode,
                'user_id' => auth()->check() ? auth()->id() : null,
                'order_number' => strtoupper(uniqid('ORD_'))
            ]);

            // 6. Gửi Email xác nhận đơn hàng
            Mail::to($customerInfo['email'])->send(new OrderMail($data));

            // 7. Gửi Email thông báo thanh toán với mã thanh toán, số tiền và thông tin ngân hàng
            Mail::to($customerInfo['email'])->send(new PaymentMail($order, $paymentCode));

            // Xóa giỏ hàng sau khi tạo đơn hàng thành công
            session()->forget('cart');

            return redirect()->back()->with('message', 'Đơn hàng đã được tạo! Vui lòng kiểm tra email để xem thông tin thanh toán và mã thanh toán.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Show orders for the authenticated user.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $query = Order::query();

        if (! (method_exists($user, 'isAdmin') && $user->isAdmin())) {
            $query->where('user_id', $user->id);
        }

        $validStatuses = ['pending', 'shipping', 'completed', 'cancelled'];
        $status = $request->query('status');
        if ($status && in_array($status, $validStatuses)) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return view('account.orders', compact('orders'));
    }

    /**
     * Show a single order detail for admin.
     */
    public function adminShow($id)
    {
        $user = auth()->user();
        if (! $user || ! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            abort(403);
        }

        $order = Order::findOrFail($id);

        return view('admin.order', compact('order'));
    }

    /**
     * Cancel an order (admin).
     */
    public function adminCancel($id)
    {
        $user = auth()->user();
        if (! $user || ! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            abort(403);
        }

        $order = Order::findOrFail($id);

        // Only allow cancelling if not already cancelled or completed
        if (in_array($order->status, ['completed','cancelled'])) {
            return redirect()->back()->with('message', 'Không thể hủy đơn trạng thái hiện tại.');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()->back()->with('message', 'Đã hủy đơn #' . ($order->order_number ?? $order->id));
    }
    public function show($id)
{
    $order = \App\Models\Order::findOrFail($id);
    $qrUrl = $this->buildPaymentQrUrl($order);
    return view('account.order-detail', compact('order', 'qrUrl'));
}
public function cancel($id)
{
    $order = \App\Models\Order::findOrFail($id);

    if ($order->status != 'pending') {
        return back()->with('message', 'Không thể hủy đơn này!');
    }

    $order->status = 'cancelled';
    $order->save();

    return back()->with('message', 'Đã hủy đơn thành công!');
}

    public function reorder($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $user = auth()->user();

        if (! $user || (! (method_exists($user, 'isAdmin') && $user->isAdmin()) && (int) $order->user_id !== (int) $user->id)) {
            abort(403);
        }

        $cart = session()->get('cart', []);
        $added = 0;
        $skipped = 0;

        foreach ($order->items as $item) {
            if (! isset($item['id']) || ! isset($item['qty']) || ! isset($item['price'])) {
                $skipped++;
                continue;
            }

            $type = $item['type'] ?? 'unknown';
            if ($type === 'pet') {
                $keyPrefix = 'pet_';
            } elseif ($type === 'food') {
                $keyPrefix = 'food_';
            } elseif ($type === 'accessory') {
                $keyPrefix = 'accessory_';
            } else {
                $keyPrefix = 'item_';
            }

            $key = $keyPrefix . $item['id'];
            $qty = max(1, (int) $item['qty']);
            $price = $item['price'];
            $name = $item['name'] ?? 'Sản phẩm';
            $image = $item['image'] ?? ($item['type'] === 'pet' ? 'https://via.placeholder.com/80' : '/images/placeholder.png');

            if (isset($cart[$key])) {
                $cart[$key]['qty'] += $qty;
            } else {
                $cart[$key] = [
                    'key' => $key,
                    'id' => $item['id'],
                    'type' => $type,
                    'name' => $name,
                    'price' => $price,
                    'qty' => $qty,
                    'image' => $image,
                ];
            }

            $added++;
        }

        session()->put('cart', $cart);

        $message = 'Đã thêm ' . $added . ' sản phẩm vào giỏ hàng.';
        if ($skipped > 0) {
            $message .= ' (' . $skipped . ' mục bị bỏ qua do dữ liệu không hợp lệ.)';
        }

        return redirect()->route('cart.index')->with('message', $message);
    }
}
