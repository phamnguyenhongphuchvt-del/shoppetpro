<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sự kiện - Shop Pet (Blue Edition)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
            :root {
        --primary-blue: #0284c7;
        --secondary-blue: #38bdf8;
        --dark-blue: #0f172a;
        --light-blue: #e0f2fe;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            }

        /* Navbar tông xanh */
        .navbar {
            background: #ffffff !important;
            border-bottom: 3px solid var(--secondary-blue);
            box-shadow: 0 4px 12px rgba(0, 119, 182, 0.1);
        }
        .navbar-brand {
            font-size: 1.5rem;
        }

        /* Tiêu đề */
        .section-title {
            font-weight: 700;
            color: var(--dark-blue);
            position: relative;
            padding-bottom: 12px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 4px;
            background: var(--secondary-blue);
            border-radius: 10px;
        }

        /* Thẻ sự kiện Blue Style */
        .event-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
            transition: all 0.3s ease;
            border: 1px solid var(--light-blue);
        }
        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 180, 216, 0.2);
            border-color: var(--secondary-blue);
        }

        /* Badge ngày tháng màu xanh */
        .date-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-blue);
            color: white;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        /* Chi tiết thời gian */
        .time-box {
            background: var(--light-blue);
            color: var(--dark-blue);
            padding: 10px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .time-box i {
            color: var(--primary-blue);
        }

        /* Nút bấm xanh */
        .btn-view {
            background: linear-gradient(45deg, var(--primary-blue), var(--secondary-blue));
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-view:hover {
            filter: brightness(1.1);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 180, 216, 0.4);
        }

        /* Nút cửa hàng */
        .btn-store {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            font-weight: 600;
            border-radius: 50px;
        }
        .btn-store:hover {
            background: var(--primary-blue);
            color: white;
        }
       .logo-text {
    background: linear-gradient(135deg, #ff85a2, #48cae4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
    }
    </style>
</head>
<body>

@include('partials.navbar')

<div class="container py-5">

    <h2 class="section-title mb-4">Sự kiện & Trưng bày</h2>

    <div class="row g-4">
        @forelse($events as $e)

        <div class="col-md-6 col-lg-4">
            <div class="card event-card h-100">

                <div class="position-relative" style="height:200px;">
                    @if($e->image)
                        <img src="{{ asset($e->image) }}" class="w-100 h-100 object-fit-cover">
                    @endif

                    <div class="date-badge">
                        {{ $e->start_date ? \Carbon\Carbon::parse($e->start_date)->format('d/m') : 'New' }}
                    </div>
                </div>

                <div class="card-body d-flex flex-column p-4">
                    <h5 class="fw-bold">{{ $e->title }}</h5>

                    <p class="text-muted small flex-grow-1">
                        {{ Str::limit(strip_tags($e->description), 100) }}
                    </p>

                    <div class="time-box mb-3">
                        <i class="fa-solid fa-calendar me-2"></i>
                        {{ $e->start_date ? \Carbon\Carbon::parse($e->start_date)->format('d/m/Y') : '' }}
                        -
                        {{ $e->end_date ? \Carbon\Carbon::parse($e->end_date)->format('d/m/Y') : '' }}
                    </div>

                    <button class="btn btn-view w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#eventModal{{ $e->id }}">
                        Xem chi tiết
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div class="modal fade" id="eventModal{{ $e->id }}">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 overflow-hidden">

                    @if($e->image)
                    <div style="height:250px;">
                        <img src="{{ asset($e->image) }}" class="w-100 h-100 object-fit-cover">
                    </div>
                    @endif

                    <div class="modal-body p-4">

                        <h4 class="fw-bold mb-3">{{ $e->title }}</h4>

                        <div class="mb-2 text-muted">
                            <i class="fa-solid fa-calendar me-2"></i>
                            {{ $e->start_date ? \Carbon\Carbon::parse($e->start_date)->format('d/m/Y H:i') : '' }}
                            -
                            {{ $e->end_date ? \Carbon\Carbon::parse($e->end_date)->format('d/m/Y H:i') : '' }}
                        </div>

                        @if(isset($e->location))
                        <div class="mb-2 text-muted">
                            <i class="fa-solid fa-location-dot me-2"></i>
                            {{ $e->location }}
                        </div>
                        @endif

                        <p class="text-secondary mt-3">
                            {!! $e->description !!}
                        </p>

                        <div class="d-flex justify-content-between mt-4">
                            <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                Đóng
                            </button>
                            <a href="{{ route('events.register', $e->id) }}" class="btn btn-view px-4">
                                Đăng ký tham gia
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        @empty
        <div class="col-12 text-center">
            <div class="p-5 bg-white rounded-4 shadow-sm">
                <h4 class="text-muted">Chưa có sự kiện nào</h4>
            </div>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>