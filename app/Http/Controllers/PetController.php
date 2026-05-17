<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetImage;
use App\Models\Accessory;
use App\Models\PetRating;
use Illuminate\Http\Request;

class PetController extends Controller
{
                // đánh giá sao //
public function rate(Request $request, $id)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:1000',
    ]);

    PetRating::create([
        'pet_id' => $id,
        'rating' => $request->rating,
        'comment' => $request->comment,
        'user_id' => auth()->id(),
    ]);

    return back()->with('success', 'Cảm ơn bạn đã đánh giá!');
}
    // Hiển thị danh sách thú cưng
    public function index(Request $request)
    {
        $q = $request->query('q');
        if($q){
            $pets = Pet::with(['images', 'ratings'])
                        ->where('name', 'like', "%{$q}%")
                        ->orWhere('type', 'like', "%{$q}%")
                        ->orderBy('name')
                        ->get();
        } else {
            $pets = Pet::with(['images', 'ratings'])->orderBy('name')->get();
        }

        $items = Accessory::orderBy('name')->get();
        return view('pets.index', compact('pets', 'items', 'q'));
    }

    // Hiển thị form thêm thú cưng
    public function addForm()
    {
        return view('pets.add');
    }

    // Thêm thú cưng
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $data['status'] = 'available';
        $data['user_id'] = auth()->id();

        $pet = Pet::create($data);

        // Handle multiple image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('pets', 'public');
                PetImage::create([
                    'pet_id' => $pet->id,
                    'image' => 'storage/' . $path,
                    'order' => $index
                ]);
            }
        }

        return redirect()->route('pets')->with('message', 'Đã đăng thú cưng thành công.');
    }

    // Hiển thị chi tiết thú cưng
    public function show($id)
    {
        $pet = Pet::with(['user', 'images'])->findOrFail($id);
        $reviews = $pet->ratings()->with('user')->latest()->paginate(5);

        return view('pets.show', compact('pet', 'reviews'));
    }

    // Bán thú cưng
    public function sell(Request $request, $id)
    {
        $pet = Pet::find($id);

        $pet->update([
            'status' => 'sold'
        ]);

        return redirect()->back()->with('message', 'Thú cưng đã được bán!');
    }

    // Mua thú cưng (người dùng) - gọi lại logic bán
    public function buy($id)
    {
        $pet = Pet::with('images')->find($id);
        if(!$pet || $pet->status != 'available'){
            return redirect()->back()->with('message', 'Thú cưng không khả dụng.');
        }

        $cart = session()->get('cart', []);
        $key = 'pet_' . $pet->id;

        // Get the first image from pet images, or fall back to the pet main image, or a placeholder URL
        $petImage = $pet->images->first()?->image ?? $pet->image ?? 'https://via.placeholder.com/80';

        if(isset($cart[$key])){
            return redirect()->route('cart.index')->with('message', 'Thú cưng này đã có trong giỏ hàng.');
        }

        $cart[$key] = [
            'key' => $key,
            'id' => $pet->id,
            'type' => 'pet',
            'name' => $pet->name,
            'price' => $pet->price,
            'qty' => 1,
            'image' => $petImage,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('message', 'Đã thêm vào giỏ hàng.');
        
    }
    
}
