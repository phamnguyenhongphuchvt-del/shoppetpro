<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pet->name ?? 'Chi tiết thú cưng' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --dark-navy: #03045e; }
        body { background-color: #f8f9fa; font-family: sans-serif; }
        .pet-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        .pet-img { height: 500px; object-fit: cover; width: 100%; }
        
        /* Rating System CSS */
        .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 1.5rem; color: #ddd; cursor: pointer; transition: color 0.2s; margin-right: 5px; }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label { color: #ffc107; }

        .pet-name-header { font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; color: var(--dark-navy); line-height: 1.2; }
        .price-text { font-size: 1.8rem; color: #0077b6; font-weight: 800; }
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
    @if(isset($pet))
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card pet-card">
                @php
                    $petImages = $pet->images ?? collect();
                    $petMainImage = $pet->image ?? null;
                @endphp
                @if($petImages->count() > 0)
                    @if($petImages->count() == 1)
                        <img src="{{ asset($petImages->first()->image) }}" class="pet-img" alt="{{ $pet->name }}">
                    @else
                        <div id="petCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($petImages as $index => $petImage)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ asset($petImage->image) }}" class="pet-img" alt="{{ $pet->name }}">
                                    </div>
                                @endforeach
                            </div>
                            @if($petImages->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#petCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#petCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            @endif
                        </div>
                    @endif
                @elseif(!empty($petMainImage))
                    <img src="{{ asset($petMainImage) }}" class="pet-img" alt="{{ $pet->name }}">
                @else
                    <div class="p-5 text-center bg-light text-muted pet-img d-flex align-items-center justify-content-center">
                        <div><i class="bi bi-image fs-1"></i><br>Không có hình ảnh</div>
                    </div>
                @endif
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="fw-bold mb-1">{{ $pet->name }}</h2>
                            <span class="badge bg-info text-dark px-3 rounded-pill">{{ $pet->type ?? 'Chưa rõ loài' }}</span>
                        </div>
                    </div>
                    <hr class="opacity-10">
                    <h5 class="fw-bold mt-3"><i class="bi bi-info-circle me-2"></i>Mô tả chi tiết:</h5>
                    <p class="text-secondary lh-lg">{{ $pet->description ?? 'Đang cập nhật mô tả cho bé cưng này...' }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card pet-card p-4 mb-4">
                <h1 class="pet-name-header mb-2">{{ $pet->name }}</h1>
                
                <div class="d-flex align-items-center mb-3">
                    @php
                        $rating = round($pet->averageRating);
                        $ratingCount = $pet->ratingCount;
                    @endphp
                    <div class="text-warning me-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $rating ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <span class="fw-bold">{{ number_format($pet->averageRating, 1) }}/5</span>
                    <span class="text-muted small ms-2">({{ $ratingCount ?: 'Chưa có' }} lượt đánh giá)</span>
                </div>

                <div class="price-text mb-4">
                    {{ number_format((float)($pet->price ?? 0), 0, ',', '.') }} <small>VND</small>
                </div>

                <div class="d-grid gap-2 mb-4">
                    @if(($pet->status ?? '') == 'available')
                        <a href="/buy/{{ $pet->id }}" class="btn btn-primary py-3 fw-bold fs-5 rounded-3 shadow-sm">
                            <i class="bi bi-cart-check me-2"></i>MUA NGAY
                        </a>
                    @else
                        <button class="btn btn-secondary py-3 fw-bold rounded-3" disabled>ĐÃ ĐƯỢC ĐẶT CHỖ</button>
                    @endif
                </div>

                <form action="{{ route('rate.pet', $pet->id) }}" method="POST" class="bg-light p-3 rounded-4 border">
                    @csrf
                    <p class="small fw-bold text-muted mb-2 text-uppercase" style="font-size: 0.7rem;">Gửi đánh giá của bạn:</p>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="star-rating">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                <label for="star{{ $i }}"><i class="bi bi-star-fill"></i></label>
                            @endfor
                        </div>
                        <button type="submit" class="btn btn-dark btn-sm px-3 rounded-pill">Gửi</button>
                    </div>
                </form>
            </div>

            <div class="card pet-card p-4 mb-4">
                <h6 class="text-muted fw-bold mb-3 text-uppercase" style="font-size: 0.75rem;">Thông tin người đăng:</h6>
                @if($pet->user)
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                            <i class="bi bi-person fs-4"></i>
                        </div>
                        <div>
                            <div class="fw-bold">{{ $pet->user->name }}</div>
                            <small class="text-muted">Thành viên uy tín</small>
                        </div>
                    </div>
                    <a href="mailto:{{ $pet->user->email }}" class="btn btn-outline-primary w-100 rounded-3">
                        <i class="bi bi-chat-dots me-2"></i>Chat với người bán
                    </a>
                @else
                    <div class="alert alert-warning py-2 small mb-0">Không tìm thấy thông tin chủ nuôi.</div>
                @endif
            </div>

            <div class="card pet-card p-4 mb-4">
                <h6 class="text-muted fw-bold mb-3 text-uppercase" style="font-size: 0.75rem;">Đánh giá và nhận xét</h6>
                <ul class="nav nav-tabs mb-3" id="reviewTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-reviews-tab" data-bs-toggle="tab" data-bs-target="#all-reviews" type="button" role="tab" aria-controls="all-reviews" aria-selected="true">Tất cả đánh giá</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="write-review-tab" data-bs-toggle="tab" data-bs-target="#write-review" type="button" role="tab" aria-controls="write-review" aria-selected="false">Viết đánh giá</button>
                    </li>
                </ul>
                <div class="tab-content" id="reviewTabContent">
                    <div class="tab-pane fade show active" id="all-reviews" role="tabpanel" aria-labelledby="all-reviews-tab">
                        @if($reviews->count() > 0)
                            @foreach($reviews as $review)
                                <div class="mb-4 pb-3 border-bottom">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning"></i>
                                            @endfor
                                        </div>
                                        <span class="ms-2 text-secondary small">{{ $review->created_at->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="mb-2 text-muted small">
                                        <i class="bi bi-person-circle me-1"></i>
                                        {{ $review->user?->name ?? 'Khách' }}
                                    </div>
                                    @if($review->comment)
                                        <p class="mb-0 text-secondary">{{ $review->comment }}</p>
                                    @else
                                        <p class="mb-0 text-secondary fst-italic">Không có nhận xét.</p>
                                    @endif
                                </div>
                            @endforeach

                            <div class="mt-3">
                                {{ $reviews->links() }}
                            </div>
                        @else
                            <div class="text-center text-muted py-4">
                                <i class="bi bi-chat-left-text fs-1"></i>
                                <p class="mb-0 mt-3">Chưa có đánh giá nào cho bé này. Hãy là người đầu tiên nhận xét!</p>
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="write-review" role="tabpanel" aria-labelledby="write-review-tab">
                        <form action="{{ route('rate.pet', $pet->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Đánh giá sao</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="rating" id="rating{{ $i }}" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="rating{{ $i }}">{{ $i }} <i class="bi bi-star-fill text-warning"></i></label>
                                        </div>
                                    @endfor
                                </div>
                                @error('rating')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="comment" class="form-label fw-bold">Nhận xét</label>
                                <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Chia sẻ cảm nhận của bạn về bé này">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Gửi đánh giá</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <small class="text-muted fst-italic" style="font-size: 0.8rem;">
                    <i class="bi bi-shield-check me-1"></i> Giao dịch an toàn qua PetShop Pro
                </small>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-danger text-center p-5 rounded-5 shadow">
        <i class="bi bi-exclamation-triangle display-1 text-danger"></i>
        <h4 class="mt-3">Rất tiếc! Không tìm thấy thông tin bé này.</h4>
        <a href="/" class="btn btn-primary mt-3 px-4 rounded-pill">Quay lại trang chủ</a>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>