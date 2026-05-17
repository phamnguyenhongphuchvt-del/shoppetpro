<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AccessoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceInfoController;
use App\Http\Controllers\AIChatController;
use App\Http\Controllers\AdminController;


Route::get('/add-pet', [PetController::class, 'addForm'])->middleware('auth');
Route::post('/add-pet', [PetController::class, 'store'])->middleware('auth');

Route::get('/sell', [PetController::class, 'sellForm'])->middleware('auth');
Route::post('/sell', [PetController::class, 'sell'])->middleware('auth');

Route::get('/history', [PetController::class, 'history']);

Route::get('/', function () {
	$events = \App\Models\Event::orderBy('start_date','asc')->take(3)->get();
	$hotPet = \App\Models\Pet::where('status', 'available')
		->orderBy('created_at', 'desc')
		->first();
	return view('home', compact('events', 'hotPet'));
});

Route::get('/pets', [PetController::class, 'index'])->name('pets');
Route::get('/pets/{id}', [PetController::class, 'show'])->name('pets.show');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{id}', [ServiceController::class, 'show'])->where('id', '[0-9]+')->name('services.show');
Route::get('/services/medical', [ServiceInfoController::class, 'medical'])->name('services.medical');
Route::get('/services/safety', [ServiceInfoController::class, 'safety'])->name('services.safety');
Route::get('/services/fast', [ServiceInfoController::class, 'fast'])->name('services.fast');
Route::get('/accessories', [AccessoryController::class, 'index'])->name('accessories');
Route::get('/accessories/{id}', [AccessoryController::class, 'show'])->name('accessories.show');
Route::post('/accessories/{id}/add-to-cart', [AccessoryController::class, 'addToCart'])->name('accessories.addToCart');
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}/register', [EventController::class, 'registerForm'])->name('events.register');
Route::post('/events/{id}/register', [EventController::class, 'register'])->name('events.register.post');
Route::post('/store', [PetController::class, 'store'])->middleware('auth');
Route::get('/sell/{id}', [PetController::class, 'sell'])->middleware('auth');
Route::get('/buy/{id}', [PetController::class, 'buy']);

// Cart & Checkout (mock)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/account/orders', [OrderController::class, 'index'])->middleware('auth')->name('account.orders');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetCode'])->name('password.email');
    Route::post('/verify-reset-code', [AuthController::class, 'verifyAndResetPassword'])->name('password.verify');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/account', function(){
	$user = auth()->user();
	return view('account.profile', compact('user'));
})->middleware('auth')->name('account.profile');
Route::get('/account/address', [AuthController::class, 'showAccountAddress'])->middleware('auth')->name('account.address');
Route::post('/account/address', [AuthController::class, 'updateAccountAddress'])->middleware('auth')->name('account.address.update');
Route::get('/account/password', [AuthController::class, 'showChangePasswordForm'])->middleware('auth')->name('account.password');
Route::post('/account/password', [AuthController::class, 'updateLoggedInPassword'])->middleware('auth')->name('account.password.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// ============ ADMIN ROUTES (Only for Admin users) ============
Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsAdmin::class])->group(function () {
	// Dashboard
	Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

	// User Management
	Route::get('/admin/users', [AdminController::class, 'usersList'])->name('admin.users.list');
	Route::get('/admin/users/create', [AdminController::class, 'userCreate'])->name('admin.users.create');
	Route::post('/admin/users', [AdminController::class, 'userStore'])->name('admin.users.store');
	Route::get('/admin/users/{id}', [AdminController::class, 'userShow'])->name('admin.users.show');
	Route::get('/admin/users/{id}/edit', [AdminController::class, 'userEdit'])->name('admin.users.edit');
	Route::post('/admin/users/{id}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
	Route::delete('/admin/users/{id}', [AdminController::class, 'userDelete'])->name('admin.users.delete');

	// Pet Management
	Route::get('/admin/pets', [AdminController::class, 'petsList'])->name('admin.pets.list');
	Route::get('/admin/pets/create', [AdminController::class, 'petCreate'])->name('admin.pets.create');
	Route::post('/admin/pets', [AdminController::class, 'petStore'])->name('admin.pets.store');
	Route::get('/admin/pets/{id}', [AdminController::class, 'petShow'])->name('admin.pets.show');
	Route::get('/admin/pets/{id}/edit', [AdminController::class, 'petEdit'])->name('admin.pets.edit');
	Route::post('/admin/pets/{id}', [AdminController::class, 'petUpdate'])->name('admin.pets.update');
	Route::post('/admin/pets/{id}/publish', [AdminController::class, 'petPublish'])->name('admin.pets.publish');
	Route::delete('/admin/pets/{id}', [AdminController::class, 'petDelete'])->name('admin.pets.delete');
	
	// Pet Management for specific user
	Route::get('/admin/users/{userId}/pets/create', [AdminController::class, 'petCreateForUser'])->name('admin.users.pets.create');
	Route::post('/admin/users/{userId}/pets', [AdminController::class, 'petStoreForUser'])->name('admin.users.pets.store');

	// Order Management
	Route::get('/admin/orders', [AdminController::class, 'ordersList'])->name('admin.orders.list');
	Route::get('/admin/orders/{id}', [AdminController::class, 'orderShow'])->name('admin.orders.show');
	Route::post('/admin/orders/{id}/status', [AdminController::class, 'orderUpdateStatus'])->name('admin.orders.updateStatus');
	Route::delete('/admin/orders/{id}', [AdminController::class, 'orderDelete'])->name('admin.orders.delete');

	// Event Management
	Route::get('/admin/events', [AdminController::class, 'eventsList'])->name('admin.events.list');
	Route::get('/admin/events/create', [AdminController::class, 'eventCreate'])->name('admin.events.create');
	Route::post('/admin/events', [AdminController::class, 'eventStore'])->name('admin.events.store');
	Route::get('/admin/events/{id}/edit', [AdminController::class, 'eventEdit'])->name('admin.events.edit');
	Route::post('/admin/events/{id}', [AdminController::class, 'eventUpdate'])->name('admin.events.update');
	Route::delete('/admin/events/{id}', [AdminController::class, 'eventDelete'])->name('admin.events.delete');

	// Service Management
	Route::get('/admin/services', [AdminController::class, 'servicesList'])->name('admin.services.list');
	Route::get('/admin/services/create', [AdminController::class, 'serviceCreate'])->name('admin.services.create');
	Route::post('/admin/services', [AdminController::class, 'serviceStore'])->name('admin.services.store');
	Route::get('/admin/services/{id}/edit', [AdminController::class, 'serviceEdit'])->name('admin.services.edit');
	Route::post('/admin/services/{id}', [AdminController::class, 'serviceUpdate'])->name('admin.services.update');
	Route::delete('/admin/services/{id}', [AdminController::class, 'serviceDelete'])->name('admin.services.delete');

	// Accessory Management
	Route::get('/admin/accessories', [AdminController::class, 'accessoriesList'])->name('admin.accessories.list');
	Route::get('/admin/accessories/create', [AdminController::class, 'accessoryCreate'])->name('admin.accessories.create');
	Route::post('/admin/accessories', [AdminController::class, 'accessoryStore'])->name('admin.accessories.store');
	Route::get('/admin/accessories/{id}/edit', [AdminController::class, 'accessoryEdit'])->name('admin.accessories.edit');
	Route::post('/admin/accessories/{id}', [AdminController::class, 'accessoryUpdate'])->name('admin.accessories.update');
	Route::delete('/admin/accessories/{id}', [AdminController::class, 'accessoryDelete'])->name('admin.accessories.delete');

	// Reports & Analytics
	Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');

	// Support Chat Management
	Route::get('/admin/support', [AdminController::class, 'supportList'])->name('admin.support.list');
	Route::get('/admin/support/{id}', [AdminController::class, 'supportShow'])->name('admin.support.show');
	Route::post('/admin/support/{id}/reply', [AdminController::class, 'supportReply'])->name('admin.support.reply');

	// Settings
	Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
});

// Legacy: keep old cancel route for backward compatibility
Route::post('/admin/orders/{id}/cancel', [OrderController::class, 'adminCancel'])
	->middleware(['auth', \App\Http\Middleware\EnsureUserIsAdmin::class])
	->name('admin.orders.cancel');

// Temporary: fill sample cart for testing
Route::get('/cart/fill-sample', function(){
	$cart = [];
	$cart['pet_1'] = [
		'key' => 'pet_1',
		'id' => 1,
		'type' => 'pet',
		'name' => 'Buddy',
		'price' => 1500000,
		'qty' => 1,
		'image' => '/images/7.jpg'
	];
	$cart['accessory_1'] = [
		'key' => 'accessory_1',
		'id' => 1,
		'type' => 'accessory',
		'name' => 'Vòng cổ da',
		'price' => 120000,
		'qty' => 2,
		'image' => '/images/collar.jpg'
	];
	session(['cart' => $cart]);
	return redirect()->route('cart.index')->with('message', 'Đã điền giỏ hàng mẫu.');
});

// Auth (simple)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

use App\Http\Controllers\MailController;

Route::get('/send-mail', [MailController::class, 'send']);

// Contact page
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::view('/help', 'pages.help')->name('help');
Route::view('/policy', 'pages.policy')->name('policy');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/hotel', 'services.hotel')->name('services.hotel');
//  chi tiết đơn hàng
Route::get('/account/orders/{id}', [OrderController::class, 'show'])
    ->middleware('auth')
    ->name('account.orders.show');
Route::get('/account/orders/{id}/reorder', [OrderController::class, 'reorder'])
    ->middleware('auth')
    ->name('account.orders.reorder');
// hủy đơn
	Route::post('/account/orders/{id}/cancel', [OrderController::class, 'cancel'])
    ->middleware('auth')
    ->name('account.orders.cancel');
Route::post('/rate/{id}', [PetController::class, 'rate'])->name('rate.pet');

// Debug QR route
Route::get('/debug/qr/{orderId}', function($orderId) {
    $order = \App\Models\Order::find($orderId);
    
    if (!$order) {
        return response()->json(['error' => 'Order not found'], 404);
    }

    $controller = new \App\Http\Controllers\Controller();
    $qrData = $controller->buildPaymentQrData($order);
    $qrUrl = $controller->buildPaymentQrUrl($order);

    return response()->json([
        'order_id' => $order->id,
        'payment_code' => $order->payment_code,
        'amount' => $order->total,
        'qr_data_payload' => $qrData,
        'qr_url' => $qrUrl,
        'bank_code' => config('payment.bank.code'),
        'account' => config('payment.bank.account_number'),
        'holder' => config('payment.bank.account_holder'),
    ]);
})->name('debug.qr');

// AI chat endpoint (widget)
Route::post('/ai-chat', [AIChatController::class, 'chat'])->name('ai.chat');
Route::post('/pets/{id}/rate', [PetController::class, 'rate'])
    ->name('rate.pet');

// Chatbox API
use App\Http\Controllers\ChatbotController;
Route::post('/api/chatbox', [ChatbotController::class, 'handle'])->name('chatbox.handle');
Route::post('/api/support-chat', [ChatbotController::class, 'support'])->middleware('auth')->name('chatbox.support');
Route::get('/api/support-chat', [ChatbotController::class, 'getSupportMessages'])->middleware('auth')->name('chatbox.support.get');