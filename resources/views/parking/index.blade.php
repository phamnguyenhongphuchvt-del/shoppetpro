<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa hàng thú cưng - PetShop Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap');
        body { font-family: 'Quicksand', sans-serif; }
    </style>
</head>
<body class="bg-gray-50">

<!-- NAVBAR -->
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">

        <!-- Logo -->
        <a href="/" class="flex items-center gap-2 text-2xl font-bold text-orange-500">
            <i class="fas fa-paw"></i> PetShop<span class="text-gray-800">Pro</span>
        </a>

        <!-- Menu -->
        <div class="hidden md:flex space-x-8 font-semibold text-gray-600">
            <a href="/" class="hover:text-orange-500">Trang chủ</a>
            <a href="/pets" class="text-orange-500">Cửa hàng</a>
            <a href="#" class="hover:text-orange-500">Dịch vụ</a>
        </div>

        <!-- Right -->
        <div class="flex items-center gap-4">

            <!-- Giỏ hàng -->
            <a href="/cart" class="relative text-gray-600 hover:text-orange-500">
                <i class="fas fa-shopping-cart text-xl"></i>
                <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full">
                    {{ session('cart_count', 0) }}
                </span>
            </a>

            <!-- Đăng bán -->
            <a href="/add-pet" class="bg-orange-100 text-orange-600 px-5 py-2 rounded-full font-bold hover:bg-orange-200">
                <i class="fas fa-plus-circle"></i> Đăng bán
            </a>
        </div>

    </div>
</nav>

<!-- HEADER -->
<header class="bg-white border-b py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-900">Cửa hàng thú cưng</h1>
        <p class="text-gray-500 mt-2">Chọn thú cưng yêu thích và thêm vào giỏ hàng 🛒</p>
    </div>
</header>

<!-- MAIN -->
<main class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-col lg:flex-row gap-8">

        <!-- SIDEBAR -->
        <aside class="w-full lg:w-1/4 space-y-8">
            <div>
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Danh mục</h3>
                <ul class="space-y-3">
                    <li><a href="#" class="flex justify-between hover:text-orange-500">Chó cảnh</a></li>
                    <li><a href="#" class="flex justify-between hover:text-orange-500">Mèo cảnh</a></li>
                   </ul>
            </div>
        </aside>

        <!-- PRODUCTS -->
        <section class="w-full lg:w-3/4">

            <p class="text-gray-500 mb-6">
                Có <b>{{ count($pets) }}</b> sản phẩm
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

                @forelse($pets as $p)
                <div class="bg-white rounded-2xl shadow hover:shadow-xl transition">

                    <!-- IMAGE -->
                    <img src="https://source.unsplash.com/400x400/?pet,{{ $p->type }}"
                         class="w-full h-60 object-cover rounded-t-2xl">

                    <!-- CONTENT -->
                    <div class="p-5">
                        <h3 class="font-bold text-lg">{{ $p->name }}</h3>

                        <p class="text-orange-500 font-bold text-xl my-2">
                            {{ number_format($p->price) }}đ
                        </p>

                        <!-- BUTTON -->
                        @if($p->status == 'available')
                        <form action="/cart/add/{{ $p->id }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full bg-gray-900 text-white py-2 rounded-xl hover:bg-orange-500 transition">
                                <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                            </button>
                        </form>
                        @else
                        <button class="w-full bg-gray-200 py-2 rounded-xl text-gray-400" disabled>
                            Hết hàng
                        </button>
                        @endif

                    </div>
                </div>
                @empty
                <p>Không có sản phẩm</p>
                @endforelse

            </div>
        </section>

    </div>
</main>

<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-400 py-10 text-center">
    <p>&copy; 2026 PetShop Pro</p>
</footer>

</body>
</html>