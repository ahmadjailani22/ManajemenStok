<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('nama_lengkap')->paginate(10);
        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username'     => 'required|unique:users,username',
            'nama_lengkap' => 'required',
            'email'        => 'nullable|email|unique:users,email',
            'role'         => 'required|in:admin,staff,manager',
            'password'     => 'required|min:6|confirmed',
        ], [
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.unique'          => 'Email sudah digunakan.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'username'     => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'role'         => $request->role,
            'password'     => md5($request->password), // sesuai sistem existing
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username'     => 'required|unique:users,username,' . $user->id_user . ',id_user',
            'nama_lengkap' => 'required',
            'email'        => 'nullable|email|unique:users,email,' . $user->id_user . ',id_user',
            'role'         => 'required|in:admin,staff,manager',
        ], [
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.unique'          => 'Email sudah digunakan.',
        ]);

        $user->update([
            'username'     => $request->username,
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'role'         => $request->role,
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    // Reset password
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update([
            'password' => md5($request->password),
        ]);

        return redirect()->route('user.index')
            ->with('success', 'Password berhasil direset.');
    }

    // Nonaktifkan / aktifkan user
    public function toggleStatus(User $user)
    {
        // Tidak boleh nonaktifkan diri sendiri
        if ($user->id_user === Auth::user()->id_user) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat mengubah status akun sendiri.');
        }

        $user->update([
            'role' => $user->role === 'staff' ? 'admin' : 'staff',
        ]);

        return redirect()->route('user.index')
            ->with('success', 'Role user berhasil diubah.');
    }

    public function destroy(User $user)
    {
        // Tidak boleh hapus diri sendiri
        if ($user->id_user === Auth::user()->id_user) {
            return redirect()->route('user.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}