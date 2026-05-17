<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng thú cưng - Pet Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  @include('partials.navbar')

  <div class="container">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Đăng thú cưng để bán</h4>
        <form method="POST" action="/add-pet" class="row g-3" enctype="multipart/form-data">
          @csrf
          <div class="col-md-6">
            <label class="form-label">Tên</label>
            <input class="form-control" name="name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Loại</label>
            <input class="form-control" name="type" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Giá (VND)</label>
            <input class="form-control" type="number" name="price" required>
          </div>
          <div class="col-12">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="description" rows="4" placeholder="Mô tả chi tiết về thú cưng (tuổi, tính cách, tiêm chủng...)" required></textarea>
          </div>

          <div class="col-12">
            <label class="form-label">Hình ảnh (có thể chọn nhiều ảnh)</label>
            <input class="form-control" type="file" name="images[]" accept="image/*" multiple>
            <small class="text-muted">Bạn có thể chọn nhiều ảnh cùng lúc. Tối đa 5120KB cho mỗi ảnh.</small>
          </div>
          <div class="col-12 text-end">
            <button class="btn btn-primary">Đăng</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
