<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($role, ['admin', 'kasir'], true),
                function ($query) use ($role) {
                    $query->where('role', $role);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalKasir = User::where('role', 'kasir')->count();

        return view('admin.users.index', compact(
            'users',
            'search',
            'role',
            'totalUsers',
            'totalAdmins',
            'totalKasir'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN TAMBAH PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('admin.users.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGGUNA BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $this->validateUser($request);

        // Password otomatis di-hash oleh Model User

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN EDIT PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, User $user)
    {
        $validated = $this->validateUser($request, $user);

        return DB::transaction(function () use ($validated, $user) {

            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $user = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mencegah perubahan role akun sendiri

            if (
                $user->id == auth()->id() &&
                $validated['role'] !== $user->role
            ) {
                return back()->withInput(
                    request()->except('password', 'password_confirmation')
                )->withErrors([
                    'role' => 'Anda tidak dapat mengubah role akun sendiri.'
                ]);
            }

            // Melindungi administrator terakhir

            if (
                $user->role === 'admin' &&
                $validated['role'] !== 'admin' &&
                $admins->count() <= 1
            ) {
                return back()->withInput(
                    request()->except('password', 'password_confirmation')
                )->withErrors([
                    'role' => 'Sistem harus memiliki minimal satu administrator.'
                ]);
            }

            // Password kosong tidak akan diubah

            if (empty($validated['password'])) {
                unset($validated['password']);
            }

            // Reset verifikasi apabila email berubah

            if ($validated['email'] !== $user->email) {
                $user->email_verified_at = null;
            }

            // Batalkan remember token jika password diganti

            if (isset($validated['password'])) {
                $user->remember_token = null;
            }

            $user->update($validated);

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'Data pengguna berhasil diperbarui.');

        }, 3);
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function destroy(User $user)
    {
        try {

            return DB::transaction(function () use ($user) {

                $admins = User::where('role', 'admin')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $user = User::whereKey($user->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mencegah penghapusan akun sendiri

                if ($user->id == auth()->id()) {
                    return back()->with(
                        'error',
                        'Anda tidak dapat menghapus akun sendiri.'
                    );
                }

                // Melindungi administrator terakhir

                if (
                    $user->role === 'admin' &&
                    $admins->count() <= 1
                ) {
                    return back()->with(
                        'error',
                        'Administrator terakhir tidak dapat dihapus.'
                    );
                }

                // Melindungi riwayat transaksi dan stok

                if (
                    $user->transactions()->exists() ||
                    $user->stockMovements()->exists()
                ) {
                    return back()->with(
                        'error',
                        'Pengguna memiliki riwayat transaksi atau stok sehingga tidak dapat dihapus.'
                    );
                }

                $user->delete();

                return redirect()
                    ->route('admin.users.index')
                    ->with('success', 'Pengguna berhasil dihapus.');

            }, 3);

        } catch (QueryException $e) {

            if (($e->errorInfo[1] ?? null) == 1451) {
                return back()->with(
                    'error',
                    'Pengguna masih terhubung dengan data lain.'
                );
            }

            throw $e;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA PENGGUNA
    |--------------------------------------------------------------------------
    */

    private function validateUser(
        Request $request,
        ?User $user = null
    ): array
    {
        $uniqueEmail = Rule::unique('users', 'email');

        if ($user) {
            $uniqueEmail->ignore($user->id);
        }

        return $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                $uniqueEmail,
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'kasir']),
            ],

            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('Password maksimal 72 byte.');
                    }
                },
            ],

        ], [

            'name.required' => 'Nama pengguna wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role pengguna tidak valid.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',

        ]);
    }
}
