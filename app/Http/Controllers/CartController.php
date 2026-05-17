<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Pet;
use App\Models\Accessory;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderNotification;
use App\Mail\PaymentMail;
use App\Mail\RemovedItemsNotificationMail;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $removedItems = [];
        $hasRemoved = false;

        // Kiểm tra sản phẩm trong giỏ hàng còn tồn tại không
        foreach($cart as $key => $item) {
            $exists = false;
            $reason = 'deleted';

            if(isset($item['type']) && $item['type'] === 'pet') {
                $pet = Pet::find($item['id']);
                if($pet && $pet->status === 'available') {
                    $exists = true;
                } elseif($pet) {
                    $reason = 'sold';
                }
            } else {
                $accessory = Accessory::find($item['id']);
                if($accessory && $accessory->stock > 0) {
                    $exists = true;
                } elseif($accessory) {
                    $reason = 'unavailable';
                }
            }

            if(!$exists) {
                $removedItems[] = [
                    'name' => $item['name'] ?? 'Sản phẩm không rõ',
                    'reason' => $reason,
                    'price' => $item['price'] ?? 0,
                    'qty' => $item['qty'] ?? 1
                ];
                unset($cart[$key]);
                $hasRemoved = true;
            }
        }

        // Lưu lại giỏ hàng đã cập nhật
        if($hasRemoved) {
            session()->put('cart', $cart);
            
            // Chỉ gửi email và hiển thị notification lần đầu tiên
            if(!session()->has('removed_items_notified')) {
                session()->put('removed_items', $removedItems);
                session()->put('removed_items_notified', true);

                // Gửi email thông báo nếu user đã đăng nhập
                if(auth()->check()) {
                    try {
                        Mail::to(auth()->user()->email)->send(new RemovedItemsNotificationMail($removedItems, auth()->user()->name));
                    } catch (\Exception $e) {
                        logger()->error('Remove items notification email failed: ' . $e->getMessage());
                    }
                }
            }
        }

        $total = 0;
        foreach($cart as $item){
            $total += $item['price'] * $item['qty'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);
            
            // Nếu giỏ hàng trống, xóa flag thông báo để lần sau có thể thông báo lại
            if(empty($cart)) {
                session()->forget('removed_items_notified');
                session()->forget('removed_items');
            }
        }
        return redirect()->route('cart.index')->with('message', 'Đã loại bỏ khỏi giỏ hàng.');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        if(!isset($cart[$id])){
            return redirect()->route('cart.index')->with('message', 'Sản phẩm không tồn tại trong giỏ hàng.');
        }

        $qty = max(1, (int) $request->input('qty', 1));
        $item = $cart[$id];

        if(isset($item['type']) && $item['type'] === 'pet'){
            $qty = 1;
        } elseif(isset($item['stock'])) {
            $qty = min($qty, max(1, $item['stock']));
        }

        $cart[$id]['qty'] = $qty;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('message', 'Số lượng giỏ hàng đã được cập nhật.');
    }

    public function checkout(Request $request)
    {
        if(!auth()->check()){
            return redirect()->route('login')->with('message', 'Vui lòng đăng nhập để thanh toán.');
        }

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'note' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);
        if(empty($cart)){
            return redirect()->route('cart.index')->with('message', 'Giỏ hàng trống.');
        }

        // Kiểm tra sản phẩm có còn tồn tại không trước khi thanh toán
        $removedItems = [];
        $validCart = [];
        foreach($cart as $key => $item) {
            $exists = false;
            $reason = 'deleted';

            if(isset($item['type']) && $item['type'] === 'pet') {
                $pet = Pet::find($item['id']);
                if($pet && $pet->status === 'available') {
                    $exists = true;
                } elseif($pet) {
                    $reason = 'sold';
                }
            } else {
                $accessory = Accessory::find($item['id']);
                if($accessory && $accessory->stock > 0) {
                    $exists = true;
                } elseif($accessory) {
                    $reason = 'unavailable';
                }
            }

            if($exists) {
                $validCart[$key] = $item;
            } else {
                $removedItems[] = [
                    'name' => $item['name'] ?? 'Sản phẩm không rõ',
                    'reason' => $reason
                ];
            }
        }

        // Nếu có sản phẩm bị xóa, thông báo lỗi
        if(!empty($removedItems)) {
            session()->put('cart', $validCart);
            
            // Chỉ gửi email và hiển thị notification lần đầu tiên
            if(!session()->has('removed_items_notified')) {
                session()->put('removed_items', $removedItems);
                session()->put('removed_items_notified', true);

                // Gửi email thông báo
                try {
                    Mail::to(auth()->user()->email)->send(new RemovedItemsNotificationMail($removedItems, auth()->user()->name));
                } catch (\Exception $e) {
                    logger()->error('Remove items notification email failed: ' . $e->getMessage());
                }
            }

            $message = 'Một số sản phẩm trong giỏ hàng không còn khả dụng. Đã tự động loại bỏ. Vui lòng kiểm tra lại và thử lại.';
            return redirect()->route('cart.index')->with('error', $message);
        }

        // Tất cả sản phẩm còn hợp lệ, tiếp tục thanh toán
        $cart = $validCart;
        if(empty($cart)){
            return redirect()->route('cart.index')->with('message', 'Giỏ hàng trống.');
        }

        $total = 0;
        foreach($cart as $item){
            $total += $item['price'] * $item['qty'];
        }

        $paymentPrefix = strtoupper(config('payment.prefix', 'MB'));
        $amountDigits = number_format(max(0, $total), 0, '', '');
        $paymentCode = $paymentPrefix . '-' . $amountDigits . '-' . strtoupper(substr(sha1(uniqid('', true)), 0, 4));

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD'.time().rand(100,999),
            'payment_code' => $paymentCode,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'note' => $request->note,
            'items' => array_values($cart),
            'total' => $total,
            'status' => 'pending'
        ]);

        // eager load user for view
        $order->load('user');
        $qrUrl = $this->buildPaymentQrUrl($order);

        // Mark pets as sold (only for cart items of type 'pet')
        foreach($cart as $item){
            if(isset($item['type']) && $item['type'] === 'pet'){
                $pet = Pet::find($item['id']);
                if($pet){
                    $pet->update(['status' => 'sold']);
                }
            }
        }

        // Send order notification email to buyer and admin (if configured)
        try {
            $recipients = [$order->email];
            $admin = env('ADMIN_EMAIL');
            if ($admin) {
                $recipients[] = $admin;
            }
            Mail::to($recipients)->send(new OrderNotification($order));
            Mail::to($order->email)->send(new PaymentMail($order, $order->payment_code));
        } catch (\Exception $e) {
            // Log but don't block the user
            logger()->error('Order email failed: ' . $e->getMessage());
        }

        session()->forget('cart');

        return view('cart.success', compact('order', 'qrUrl'));
    }
}
