<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::orderBy('role')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'opd' => ['nullable', 'string', 'max:255'],
        ], [
            'username.required' => 'Username / NIP wajib diisi.',
            'username.unique' => 'Username / NIP sudah terdaftar.',
            'username.alpha_dash' => 'Username / NIP hanya boleh berisi huruf, angka, strip, atau garis bawah.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        User::create($validated);

        return redirect()->route('admin.users.index')->with('status', "Pengguna {$validated['name']} ({$validated['username']}) berhasil ditambahkan.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', "Pengguna {$name} berhasil dihapus.");
    }
}
