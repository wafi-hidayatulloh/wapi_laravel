<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - WAPI Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        .card-header { border-radius: 15px 15px 0 0 !큽; }
        .form-control:focus { box-shadow: none; border-color: #ffc107; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0 fw-bold">Edit Data Rental: {{ $rental->customer_name }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="/rentals/update/{{ $rental->id }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Pelanggan</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ $rental->customer_name }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis PS</label>
                            <select name="ps_name" class="form-select">
                                <option value="PS2" {{ $rental->ps_name == 'PS2' ? 'selected' : '' }}>PS2</option>
                                <option value="PS3" {{ $rental->ps_name == 'PS3' ? 'selected' : '' }}>PS3</option>
                                <option value="PS4" {{ $rental->ps_name == 'PS4' ? 'selected' : '' }}>PS4</option>
                                <option value="PS5" {{ $rental->ps_name == 'PS5' ? 'selected' : '' }}>PS5</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Durasi (Jam)</label>
                            <input type="number" name="hours" class="form-control" value="{{ $rental->hours }}" min="1" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning fw-bold">Simpan Perubahan</button>
                            <a href="/rentals" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>