<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Accessory;

class AccessoryController extends Controller
{
    public function index()
    {
        $items = Accessory::orderBy('name')->get();
        return view('accessories.index', compact('items'));
    }

    public function show($id)
    {
        $item = Accessory::findOrFail($id);
        return view('accessories.show', compact('item'));
    }

    public function addToCart(Request $request, $id)
    {
        $item = Accessory::findOrFail($id);
        $qty = max(1, (int) $request->input('qty', 1));

        $cart = session()->get('cart', []);
        $key = ($item->type === 'food' ? 'food_' : 'accessory_') . $item->id;
        $currentQty = $cart[$key]['qty'] ?? 0;
        $available = $item->stock ?? 0;

        if ($available <= 0) {
            return redirect()->route('cart.index')->with('message', 'Sản phẩm đã hết hàng.');
        }

        $newQty = min($available, $currentQty + $qty);

        if(isset($cart[$key])){
            $cart[$key]['qty'] = $newQty;
            $cart[$key]['stock'] = $available;
        } else {
            $cart[$key] = [
                'key' => $key,
                'id' => $item->id,
                'type' => $item->type ?? 'accessory',
                'name' => $item->name,
                'price' => $item->price,
                'qty' => $newQty,
                'stock' => $available,
                'image' => $item->image,
            ];
        }

        session()->put('cart', $cart);

        if ($newQty === $currentQty) {
            $message = 'Bạn đã đạt số lượng tối đa của sản phẩm này.';
        } elseif ($newQty < $currentQty + $qty) {
            $message = 'Số lượng đã được điều chỉnh vì chỉ còn ' . $available . ' sản phẩm.';
        } else {
            $message = 'Đã thêm vào giỏ hàng.';
        }

        return redirect()->route('cart.index')->with('message', $message);
    }
}
