<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user
     */
    public function index(Request $request)
    {
        $users = User::where('role', 'user')
            ->when($request->search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Detail user dan histori booking
     */
    public function show(User $user)
    {
        $user->load(['bookings' => function ($q) {
            $q->latest()->take(10);
        }, 'bookings.schedule.route', 'bookings.payment']);

        $stats = [
            'total_bookings' => $user->bookings()->count(),
            'total_spent' => $user->bookings()->where('status', 'confirmed')->sum('total_price'),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    /**
     * Bantu reset password ke password sementara
     */
    public function resetPassword(User $user)
    {
        // 1. Generate password acak 8 karakter
        $tempPassword = Str::upper(Str::random(4)) . rand(1000, 9999);
        
        // 2. Update di database
        $user->update([
            'password' => Hash::make($tempPassword)
        ]);

        // 3. Kembalikan dengan pesan sukses + bawa password sementara ke session flash
        return back()->with([
            'success' => "Password berhasil di-reset untuk {$user->name}.",
            'temp_password' => $tempPassword,
            'target_user' => $user
        ]);
    }

    /**
     * Hapus user (opsional)
     */
    public function destroy(User $user)
    {
        if ($user->bookings()->whereIn('status', ['pending', 'awaiting_confirmation'])->exists()) {
            return back()->with('error', 'User tidak dapat dihapus karena memiliki transaksi aktif.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
