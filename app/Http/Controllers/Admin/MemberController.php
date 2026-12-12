<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $members = User::query()
            ->where('role', 'member')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('member_number', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('created_at')
            ->get();

        // Stats (member saja)
        $total   = User::where('role', 'member')->count();
        $aktif   = User::where('role', 'member')->where('is_active', true)->count();
        $nonaktif = $total - $aktif;

        return view('admin.kelola_anggota', compact('members', 'q', 'total', 'aktif', 'nonaktif'));
    }

    public function updateStatus($id, $status)
        {
            // 1. Cari anggota berdasarkan ID atau berikan error 404 jika tidak ketemu
            $member = User::findOrFail($id);

            // 2. Update kolom is_active (1 untuk Aktif, 0 untuk Nonaktif)
            $member->is_active = $status;
            $member->save();

            // 3. Kembali ke halaman manajemen anggota dengan pesan sukses
            return redirect()->back()->with('status', 'Status ' . $member->name . ' berhasil diubah!');
        }
}
