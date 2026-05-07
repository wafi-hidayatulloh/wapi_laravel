<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;

class RentalController extends Controller
{
    /**
     * Menampilkan daftar semua rental (Halaman Utama)
     */
    public function index() 
    {
        $rentals = Rental::all();
        return view('rentals.index', compact('rentals'));
    }

    /**
     * Menampilkan form untuk tambah data
     */
    public function create()
    {
        return view('rentals.create');
    }

    /**
     * Menyimpan data rental baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'ps_name'       => 'required',
            'customer_name' => 'required',
            'hours'         => 'required|integer|min:1'
        ]);

        $rental = Rental::create([
            'ps_name'       => $request->ps_name,
            'customer_name' => $request->customer_name,
            'hours'         => $request->hours,
            'price'         => $request->hours * 10000, // Kalkulasi otomatis
        ]);

        if (!$request->wantsJson()) {
            return redirect('/rentals')->with('success', 'Data berhasil ditambahkan');
        }

        return response()->json(['message' => 'Data berhasil ditambahkan', 'data' => $rental], 201);
    }

    /**
     * Menampilkan form untuk edit data
     */
    public function edit($id)
    {
        $rental = Rental::findOrFail($id);
        return view('rentals.edit', compact('rental'));
    }

    /**
     * Memperbarui data rental (Update)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'ps_name'       => 'required',
            'customer_name' => 'required',
            'hours'         => 'required|integer|min:1'
        ]);

        $rental = Rental::findOrFail($id);
        $rental->update([
            'ps_name'       => $request->ps_name,
            'customer_name' => $request->customer_name,
            'hours'         => $request->hours,
            'price'         => $request->hours * 10000,
        ]);

        if (!$request->wantsJson()) {
            return redirect('/rentals')->with('success', 'Data berhasil diupdate');
        }

        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $rental]);
    }

    /**
     * Menghapus data rental
     */
    public function destroy(Request $request, $id) 
    {
        $rental = Rental::findOrFail($id);
        $rental->delete();

        if (!$request->wantsJson()) {
            return redirect('/rentals')->with('success', 'Data berhasil dihapus');
        }

        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    /**
     * Menampilkan detail satu data (Untuk API)
     */
    public function show($id)
    {
        $data = Rental::find($id);

        if (!$data) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json($data);
    }
}