<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pet;
use App\Models\Order;
use App\Models\Event;
use App\Models\Service;
use App\Models\Accessory;
use App\Models\SupportConversation;
use App\Models\SupportMessage;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_pets' => Pet::count(),
            'total_revenue' => Order::sum('total'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
        ];

        $recent_orders = Order::orderBy('created_at', 'desc')->take(10)->get();
        $recent_users = User::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'recent_users'));
    }

    /**
     * User Management - List all users
     */
    public function usersList(Request $request)
    {
        $search = $request->query('search');

        $users = User::when($search, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(15)
        ->withQueryString();

        return view('admin.users.list', compact('users', 'search'));
    }

    /**
     * User Management - Create user form
     */
    public function userCreate()
    {
        return view('admin.users.create');
    }

    /**
     * User Management - Store new user
     */
    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin,seller',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.list')
            ->with('success', 'Người dùng mới đã được tạo thành công.');
    }

    /**
     * User Management - Show user details
     */
    public function userShow($id)
    {
        $user = User::findOrFail($id);
        $orders = $user->orders ?? collect();
        $pets = $user->pets ?? collect();

        return view('admin.users.show', compact('user', 'orders', 'pets'));
    }

    /**
     * User Management - Edit user
     */
    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * User Management - Update user
     */
    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,admin,seller',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.show', $id)
            ->with('success', 'Người dùng đã được cập nhật.');
    }

    /**
     * User Management - Delete user
     */
    public function userDelete($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting the last admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() === 1) {
            return back()->with('error', 'Không thể xóa admin duy nhất.');
        }

        $user->delete();
        return redirect()->route('admin.users.list')
            ->with('success', 'Người dùng đã được xóa.');
    }

    /**
     * Pet Management - List all pets
     */
    public function petsList(Request $request)
    {
        $search = $request->query('table_search');
        $status = $request->query('status');

        $pets = Pet::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                          ->orWhere('breed', 'like', "%{$search}%");
                });
            })
            ->when($status && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pets.list', compact('pets', 'search', 'status'));
    }

    /**
     * Pet Management - Create form
     */
    public function petCreate()
    {
        $users = User::where('role', '!=', 'admin')->get();
        return view('admin.pets.create_admin', compact('users'));
    }

    /**
     * Pet Management - Store pet
     */
    public function petStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:pending,available,sold,reserved',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        Pet::create($validated);

        return redirect()->route('admin.pets.list')
            ->with('success', 'Thú cưng đã được thêm thành công.');
    }

    /**
     * Pet Management - Show pet details
     */
    public function petShow($id)
    {
        $pet = Pet::with('user')->findOrFail($id);
        return view('admin.pets.show', compact('pet'));
    }

    /**
     * Pet Management - Edit pet
     */
    public function petEdit($id)
    {
        $pet = Pet::findOrFail($id);
        return view('admin.pets.edit', compact('pet'));
    }

    /**
     * Pet Management - Update pet
     */
    public function petUpdate(Request $request, $id)
    {
        $pet = Pet::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,sold,reserved',
        ]);

        $pet->update($validated);

        return redirect()->route('admin.pets.show', $id)
            ->with('success', 'Thú cưng đã được cập nhật.');
    }

    /**
     * Pet Management - Publish pet to shop
     */
    public function petPublish($id)
    {
        $pet = Pet::findOrFail($id);
        
        $pet->update(['status' => 'available']);

        return back()->with('success', 'Thú cưng đã được đăng lên cửa hàng.');
    }

    /**
     * Pet Management - Create form for user
     */
    public function petCreateForUser($userId)
    {
        $user = User::findOrFail($userId);
        return view('admin.pets.create', compact('user'));
    }

    /**
     * Pet Management - Store pet for user
     */
    public function petStoreForUser(Request $request, $userId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:pending,available,sold,reserved',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $validated['user_id'] = $userId;

        Pet::create($validated);

        return redirect()->route('admin.users.show', $userId)
            ->with('success', 'Thú cưng đã được thêm thành công.');
    }

    /**
     * Pet Management - Delete pet
     */
    public function petDelete($id)
    {
        $pet = Pet::findOrFail($id);
        $pet->delete();

        return redirect()->route('admin.pets.list')
            ->with('success', 'Thú cưng đã được xóa.');
    }

    /**
     * Order Management - List all orders
     */
    public function ordersList(Request $request)
    {
        $search = $request->query('table_search');

        $orders = Order::with('user')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                          ->orWhere('id', $search)
                          ->orWhereHas('user', function ($query) use ($search) {
                              $query->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                          });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.list', compact('orders', 'search'));
    }

    /**
     * Order Management - Show order details
     */
    public function orderShow($id)
    {
        $order = Order::with('user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Order Management - Update order status
     */
    public function orderUpdateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'note' => 'nullable|string',
        ]);

        $order->update([
            'status' => $validated['status'],
            'note' => $validated['note'] ?? $order->note,
        ]);

        return back()->with('success', 'Trạng thái đơn hàng đã được cập nhật.');
    }

    /**
     * Order Management - Delete order
     */
    public function orderDelete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('admin.orders.list')
            ->with('success', 'Đơn hàng đã được xóa.');
    }

    /**
     * Event Management - List all events
     */
    public function eventsList(Request $request)
    {
        $search = $request->query('search', '');
        $status = $request->query('status', '');

        $events = Event::when($search, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            });
        })
        ->when($status && $status !== '', function ($query) use ($status) {
            if ($status === 'upcoming') {
                $query->whereDate('start_date', '>', now());
            } elseif ($status === 'ended') {
                $query->whereDate('end_date', '<', now());
            } elseif ($status === 'ongoing') {
                $query->whereDate('start_date', '<=', now())
                      ->whereDate('end_date', '>=', now());
            }
        })
        ->orderBy('start_date', 'desc')
        ->paginate(15)
        ->withQueryString();

        return view('admin.events.list', compact('events', 'search', 'status'));
    }

    /**
     * Event Management - Create event
     */
    public function eventCreate()
    {
        return view('admin.events.create');
    }

    /**
     * Event Management - Store event
     */
    public function eventStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'location' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        Event::create($validated);

        return redirect()->route('admin.events.list')
            ->with('success', 'Sự kiện đã được tạo.');
    }

    /**
     * Event Management - Edit event
     */
    public function eventEdit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Event Management - Update event
     */
    public function eventUpdate(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'location' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $event->update($validated);

        return redirect()->route('admin.events.list')
            ->with('success', 'Sự kiện đã được cập nhật.');
    }

    /**
     * Event Management - Delete event
     */
    public function eventDelete($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('admin.events.list')
            ->with('success', 'Sự kiện đã được xóa.');
    }

    /**
     * Service Management - List all services
     */
    public function servicesList()
    {
        $services = Service::paginate(15);
        return view('admin.services.list', compact('services'));
    }

    /**
     * Service Management - Create service
     */
    public function serviceCreate()
    {
        return view('admin.services.create');
    }

    /**
     * Service Management - Store service
     */
    public function serviceStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        Service::create($validated);

        return redirect()->route('admin.services.list')
            ->with('success', 'Dịch vụ đã được tạo.');
    }

    /**
     * Service Management - Edit service
     */
    public function serviceEdit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Service Management - Update service
     */
    public function serviceUpdate(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $service->update($validated);

        return redirect()->route('admin.services.list')
            ->with('success', 'Dịch vụ đã được cập nhật.');
    }

    /**
     * Service Management - Delete service
     */
    public function serviceDelete($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('admin.services.list')
            ->with('success', 'Dịch vụ đã được xóa.');
    }

    /**
     * Support Chat Management - List all support conversations
     */
    public function supportList(Request $request)
    {
        $query = SupportConversation::withCount('messages')
            ->orderBy('updated_at', 'desc');

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($builder) use ($search) {
                $builder->where('last_message', 'like', '%' . $search . '%')
                    ->orWhere('last_sender', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%')
                          ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $conversations = $query->paginate(15)->appends($request->only('q'));

        return view('admin.support.list', compact('conversations'));
    }

    /**
     * Support Chat Management - Show conversation details
     */
    public function supportShow($id)
    {
        $conversation = SupportConversation::with(['messages.user'])->findOrFail($id);

        return view('admin.support.show', compact('conversation'));
    }

    /**
     * Support Chat Management - Admin reply
     */
    public function supportReply(Request $request, $id)
    {
        $conversation = SupportConversation::findOrFail($id);

        $validated = $request->validate([
            'message' => 'nullable|string',
            'close' => 'nullable|integer',
        ]);

        $messageText = $validated['message'] ?? null;
        if (!$messageText && $request->filled('close')) {
            $messageText = 'Phiên hỗ trợ đã được đóng bởi nhân viên hỗ trợ.';
        }

        if (!$messageText) {
            return redirect()->back()->withErrors(['message' => 'Vui lòng nhập nội dung phản hồi hoặc chọn Đóng.']);
        }

        SupportMessage::create([
            'conversation_id' => $conversation->id,
            'user_id' => auth()->id(),
            'sender' => 'admin',
            'message' => $messageText,
        ]);

        $conversation->update([
            'last_message' => $messageText,
            'last_sender' => 'admin',
            'status' => isset($validated['close']) ? 'closed' : 'open',
        ]);

        $successText = isset($validated['close']) ? 'Đã đóng phiên hỗ trợ.' : 'Đã gửi phản hồi cho khách hàng.';

        return redirect()->route('admin.support.show', $conversation->id)
            ->with('success', $successText);
    }

    /**
     * Accessory Management - List all accessories
     */
    public function accessoriesList()
    {
        $accessories = Accessory::paginate(15);
        return view('admin.accessories.list', compact('accessories'));
    }

    /**
     * Accessory Management - Create accessory
     */
    public function accessoryCreate()
    {
        return view('admin.accessories.create');
    }

    /**
     * Accessory Management - Store accessory
     */
    public function accessoryStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('accessories', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        Accessory::create($validated);

        return redirect()->route('admin.accessories.list')
            ->with('success', 'Phụ kiện đã được tạo.');
    }

    /**
     * Accessory Management - Edit accessory
     */
    public function accessoryEdit($id)
    {
        $accessory = Accessory::findOrFail($id);
        return view('admin.accessories.edit', compact('accessory'));
    }

    /**
     * Accessory Management - Update accessory
     */
    public function accessoryUpdate(Request $request, $id)
    {
        $accessory = Accessory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('accessories', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        $accessory->update($validated);

        return redirect()->route('admin.accessories.list')
            ->with('success', 'Phụ kiện đã được cập nhật.');
    }

    /**
     * Accessory Management - Delete accessory
     */
    public function accessoryDelete($id)
    {
        $accessory = Accessory::findOrFail($id);
        $accessory->delete();

        return redirect()->route('admin.accessories.list')
            ->with('success', 'Phụ kiện đã được xóa.');
    }

    /**
     * Reports & Analytics
     */
    public function reports()
    {
        $monthly_revenue = Order::selectRaw('MONTH(created_at) as month, SUM(total_price) as revenue')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();

        $top_pets = Pet::withCount('orders')
            ->orderByDesc('orders_count')
            ->take(10)
            ->get();

        $top_accessories = Accessory::withCount('orders')
            ->orderByDesc('orders_count')
            ->take(10)
            ->get();

        $order_status_stats = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.reports', compact('monthly_revenue', 'top_pets', 'top_accessories', 'order_status_stats'));
    }

    /**
     * Settings
     */
    public function settings()
    {
        return view('admin.settings');
    }
}
