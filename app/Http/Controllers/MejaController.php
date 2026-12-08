<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Http\Request;

class MejaController extends Controller
{
    public function index()
    {
        $mejas = Meja::orderByDesc('id')->get();
        return view('meja.index', compact('mejas'));
    }

    public function create()
    {
        return view('meja.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Meja::create($data);

        return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan!');
    }

    public function edit(Meja $meja)
    {
        return view('meja.form', compact('meja'));
    }

    public function update(Request $request, Meja $meja)
    {
        $data = $this->validated($request);

        $meja->update($data);

        return redirect()->route('meja.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Meja $meja)
    {
        $meja->delete();
        return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nomor_meja' => 'required|string|max:50',
            'kapasitas'  => 'required|integer|min:1',
            'status'     => 'required|in:tersedia,terisi',
        ]);
    }
}
