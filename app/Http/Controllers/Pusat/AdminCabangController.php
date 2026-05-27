<?php

namespace App\Http\Controllers\Pusat;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCabangController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $admins = User::query()
            ->where('role', 'ADM_CAB')
            ->when($q !== '', function ($b) use ($q) {
                $b->where(function ($w) use ($q) {
                    $w->where('username', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('nama', 'like', '%'.$q.'%');
                });
            })
            ->orderBy('username')
            ->paginate(15)
            ->withQueryString();

        return view('pusat.admin-cabang.index', compact('admins', 'q'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('pusat.admin-cabang.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'nama' => $data['nama'] ?? null,
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'ADM_CAB',
        ]);

        return redirect()->route('pusat.admin-cabang.index')->with('success', 'Admin cabang berhasil ditambahkan.');
    }

    public function edit(User $admin_cabang): View
    {
        abort_unless($admin_cabang->role === 'ADM_CAB', 404);

        return view('pusat.admin-cabang.edit', ['admin' => $admin_cabang]);
    }

    public function update(Request $request, User $admin_cabang): RedirectResponse
    {
        abort_unless($admin_cabang->role === 'ADM_CAB', 404);

        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username,'.$admin_cabang->id],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:191', 'unique:users,email,'.$admin_cabang->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $admin_cabang->nama = $data['nama'] ?? null;
        $admin_cabang->username = $data['username'];
        $admin_cabang->email = $data['email'];
        if (! empty($data['password'])) {
            $admin_cabang->password = $data['password'];
        }
        $admin_cabang->save();

        return redirect()->route('pusat.admin-cabang.index')->with('success', 'Admin cabang diperbarui.');
    }

    public function destroy(User $admin_cabang): RedirectResponse
    {
        abort_unless($admin_cabang->role === 'ADM_CAB', 404);

        $admin_cabang->delete();

        return redirect()->route('pusat.admin-cabang.index')->with('success', 'Admin cabang dihapus.');
    }
}
