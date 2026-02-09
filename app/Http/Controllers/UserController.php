<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,siswa',

            // PERUBAHAN DISINI:
            // Kelas wajib untuk Admin maupun Siswa
            'kelas' => 'required|string|max:50',

            // NIS hanya wajib jika role = siswa
            'nis' => 'nullable|required_if:role,siswa|numeric',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->role === 'admin' ? 1 : 0,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
        ]);

        return back()->with('success', 'User berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,siswa',
            'password' => 'nullable|min:6',

            // PERUBAHAN DISINI:
            'kelas' => 'required|string|max:50', // Wajib untuk semua
            'nis' => 'nullable|required_if:role,siswa', // Hanya siswa
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->role === 'admin' ? 1 : 0,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data user diperbarui!');
    }

    public function destroy($id)
    {
        if (auth()->id() == $id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }
        User::findOrFail($id)->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }
}
