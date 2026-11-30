<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    // ---- Khusus Admin: CRUD staff & pegawai ----
    public function index()
    {
        $staffs = User::orderBy('name')->get();
        return view('staff.index', compact('staffs'));
    }

    public function create()
    {
        return view('staff.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PEGAWAI])],
        ]);

        User::create($data); // password otomatis di-hash oleh casts()

        return redirect()->route('staff.index')->with('success', 'Staff berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        return view('staff.form', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($staff->id)],
            'password' => 'nullable|string|min:6',
            'role'     => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PEGAWAI])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diganti
        }

        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Staff berhasil diperbarui.');
    }

    public function destroy(Request $request, User $staff)
    {
        if ($staff->id === $request->user()->id) {
            return back()->withErrors(['hapus' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        $staff->delete();
        return redirect()->route('staff.index')->with('success', 'Staff berhasil dihapus.');
    }

    // ---- Admin & Pegawai: lihat profil sendiri (read only) ----
    public function profil(Request $request)
    {
        return view('staff.profil', ['user' => $request->user()]);
    }
}
