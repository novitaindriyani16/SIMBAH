<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AODanaManagementController extends Controller
{
    public function index()
    {
        $aoDana = User::where('role', 'ao_dana')
            ->orderBy('name')
            ->get();

        return view('kepala.daftarAO.index', compact('aoDana'));
    }

    public function create()
    {
        return view('kepala.daftarAO.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Nama AO Dana wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'ao_dana',
        ]);

        return redirect()
            ->route('kepala.ao.index')
            ->with('success', 'AO Dana berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $ao = User::where('role', 'ao_dana')
            ->findOrFail($id);

        return view('kepala.ao.edit', compact('ao'));
    }

    public function update(Request $request, $id)
    {
        $ao = User::where('role', 'ao_dana')
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $ao->id,
        ]);

        $ao->name = $request->name;
        $ao->email = $request->email;

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ]);

            $ao->password = $request->password;
        }

        $ao->save();

        return redirect()
            ->route('kepala.ao.index')
            ->with('success', 'Data AO Dana berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $ao = User::where('role', 'ao_dana')
            ->findOrFail($id);

        $ao->delete();

        return redirect()
            ->route('kepala.ao.index')
            ->with('success', 'AO Dana berhasil dihapus.');
    }
}