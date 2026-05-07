<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rental PS - WAPI Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; overflow: hidden; }
    </style>
</head>
<body>

<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h4 class="mb-0">Daftar Rental PlayStation</h4>
            <a href="/rentals/create" class="btn btn-light btn-sm fw-bold">+ Tambah Rental Baru</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama Pelanggan</th>
                        <th>Jenis PS</th>
                        <th>Durasi</th>
                        <th>Total Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rentals as $rental)
                    <tr>
                        <td>{{ $rental->id }}</td>
                        <td><strong>{{ $rental->customer_name }}</strong></td>
                        <td><span class="badge bg-info text-dark">{{ $rental->ps_name }}</span></td>
                        <td>{{ $rental->hours }} Jam</td>
                        <td>Rp {{ number_format($rental->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="/rentals/edit/{{ $rental->id }}" class="btn btn-warning btn-sm">Edit</a>
                            
                            <form action="/rentals/delete/{{ $rental->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus data {{ $rental->customer_name }}?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <p class="mb-0">Belum ada data rental.</p>
                            <small>Klik "Tambah Rental Baru" untuk mengisi.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-muted text-center py-3">
            &copy; 2026 WAPI Laravel Project
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>