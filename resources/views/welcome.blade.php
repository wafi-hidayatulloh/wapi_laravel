<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rental PS - WAPI Laravel</title>
    <!-- Bootstrap CSS untuk tampilan bagus -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Rental PlayStation</h4>
            <span class="badge bg-light text-primary">{{ count($rentals) }} Total Data</span>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis PS</th>
                        <th>Durasi (Jam)</th>
                        <th>Total Harga</th>
                        <th>Waktu Rental</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $rental)
                    <tr>
                        <td>{{ $rental->id }}</td>
                        <td><strong>{{ $rental->customer_name }}</strong></td>
                        <td><span class="badge bg-info text-dark">{{ $rental->ps_name }}</span></td>
                        <td>{{ $rental->hours }} Jam</td>
                        <td>Rp {{ number_format($rental->price ?? ($rental->hours * 10000), 0, ',', '.') }}</td>
                        <td>{{ $rental->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Data kosong, cok. Sila seeder dulu!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted text-center">
            &copy; 2026 WAPI Laravel Project
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>