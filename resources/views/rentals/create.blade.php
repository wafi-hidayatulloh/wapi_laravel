<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Rental PS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Form Tambah Rental</h5>
                    </div>
                    <div class="card-body">
                        <form action="/rentals/store" method="POST">
                            @csrf <div class="mb-3">
                                <label class="form-label">Nama Pelanggan</label>
                                <input type="text" name="customer_name" class="form-control" required placeholder="Masukkan nama...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jenis PS</label>
                                <select name="ps_name" class="form-select" required>
                                    <option value="PS2">PS2</option>
                                    <option value="PS3">PS3</option>
                                    <option value="PS4">PS4</option>
                                    <option value="PS5">PS5</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Durasi (Jam)</label>
                                <input type="number" name="hours" class="form-control" min="1" required placeholder="Contoh: 2">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/rentals" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-success">Simpan Rental</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>