<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $pagination = 10;

        $query = User::with('roleRel')
            ->select('id', 'nama_user', 'username', 'role', 'foto');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_user', 'like', '%' . $request->search . '%')
                    ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        $user = $query->orderBy('nama_user')->paginate($pagination)->withQueryString();

        return view('user.index', compact('user'))
            ->with('i', ($request->input('page', 1) - 1) * $pagination);
    }

    public function create(): View
    {
        $role = Role::orderBy('nama')->get();
        return view('user.create', compact('role'));
    }

    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'nama_user' => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username',
            'role'      => 'required|exists:role,id',
            'password'  => 'nullable|min:6',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'role.required' => 'Role wajib dipilih.',
            'role.exists'   => 'Role tidak valid.',
        ]);

        $password = $request->filled('password')
            ? bcrypt($request->password)
            : bcrypt('123456');

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto_user', 'public');
        }

        User::create([
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'password'  => $password,
            'role'      => $request->role, // ⭐ sudah benar
            'foto'      => $fotoPath,
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $user = User::findOrFail($id);
        $role = Role::orderBy('nama')->get();

        return view('user.edit', compact('user', 'role'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username,' . $id,
            'role'      => 'required|exists:role,id',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = User::findOrFail($id);

        $dataUpdate = [
            'nama_user' => $request->nama_user,
            'username'  => $request->username,
            'role'      => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'regex:/[a-zA-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ],
            ]);

            $dataUpdate['password'] = bcrypt($request->password);
        }

        if ($request->hasFile('foto')) {

            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $dataUpdate['foto'] = $request->file('foto')->store('foto_user', 'public');
        }

        $user->update($dataUpdate);

        return redirect()->route('user.index')
            ->with('success', 'Data user berhasil diubah.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Data user berhasil dihapus.');
    }
}
