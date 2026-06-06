<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Kantah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    /**
     * Hanya Admin Kanwil yang boleh mengakses seluruh fitur ini.
     * Dipastikan lewat middleware 'role:admin_kanwil' di routes/web.php.
     */

    // ── Daftar semua pengguna ─────────────────────────────────
    public function index(Request $request)
    {
        $query = Pengguna::with('kantah')->orderBy('role')->orderBy('nama_lengkap');

        if ($request->filled('role'))   $query->where('role',   $request->role);
        if ($request->filled('kantah')) $query->where('id_kantah', $request->kantah);
        if ($request->filled('status')) $query->where('status_aktif', $request->status);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn($s) =>
                $s->where('nama_lengkap', 'LIKE', "%{$q}%")
                  ->orWhere('nip', 'LIKE', "%{$q}%")
                  ->orWhere('email', 'LIKE', "%{$q}%")
            );
        }

        $pengguna = $query->paginate(15)->withQueryString();
        $kantahList = Kantah::orderBy('nama_kantah')->get();

        return view('pengguna.index', compact('pengguna', 'kantahList'));
    }

    // ── Form tambah pengguna ──────────────────────────────────
    public function create()
    {
        $kantahList = Kantah::orderBy('nama_kantah')->get();
        return view('pengguna.create', compact('kantahList'));
    }

    // ── Simpan pengguna baru ──────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'nip'          => 'required|string|max:30|unique:pengguna,nip',
            'nama_lengkap' => 'required|string|max:100',
            'email'        => 'required|email|max:100|unique:pengguna,email',
            'password'     => 'required|string|min:8|confirmed',
            'role'         => 'required|in:pegawai,admin_kantah,admin_kanwil',
            'id_kantah'    => 'nullable|exists:kantah,id_kantah',
            'jabatan'      => 'nullable|string|max:100',
            'pangkat'      => 'nullable|string|max:100',
            'golongan'     => 'nullable|string|max:10',
            'status_aktif' => 'required|in:0,1',
        ], [
            'nip.unique'   => 'NIP sudah terdaftar dalam sistem.',
            'email.unique' => 'Alamat e-mail sudah terdaftar dalam sistem.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        // Admin Kanwil tidak memerlukan id_kantah
        $idKantah = $request->role === 'admin_kanwil' ? null : $request->id_kantah;

        Pengguna::create([
            'nip'          => $request->nip,
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'id_kantah'    => $idKantah,
            'jabatan'      => $request->jabatan,
            'pangkat'      => $request->pangkat,
            'golongan'     => $request->golongan,
            'status_aktif' => (int) $request->status_aktif,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', "Akun {$request->nama_lengkap} berhasil ditambahkan.");
    }

    // ── Detail pengguna ───────────────────────────────────────
    public function show(Pengguna $pengguna)
    {
        $pengguna->load('kantah');
        $totalUsulan    = $pengguna->usulan()->count();
        $usulanTerbaru  = $pengguna->usulan()
            ->with('jenisUsulan')
            ->orderByDesc('tanggal_pengajuan')
            ->take(5)->get();

        return view('pengguna.show', compact('pengguna', 'totalUsulan', 'usulanTerbaru'));
    }

    // ── Form edit pengguna ────────────────────────────────────
    public function edit(Pengguna $pengguna)
    {
        $kantahList = Kantah::orderBy('nama_kantah')->get();
        return view('pengguna.edit', compact('pengguna', 'kantahList'));
    }

    // ── Update data pengguna ──────────────────────────────────
    public function update(Request $request, Pengguna $pengguna)
    {
        $request->validate([
            'nip'          => ['required','string','max:30',
                                Rule::unique('pengguna','nip')->ignore($pengguna->id_pengguna,'id_pengguna')],
            'nama_lengkap' => 'required|string|max:100',
            'email'        => ['required','email','max:100',
                                Rule::unique('pengguna','email')->ignore($pengguna->id_pengguna,'id_pengguna')],
            'role'         => 'required|in:pegawai,admin_kantah,admin_kanwil',
            'id_kantah'    => 'nullable|exists:kantah,id_kantah',
            'jabatan'      => 'nullable|string|max:100',
            'pangkat'      => 'nullable|string|max:100',
            'golongan'     => 'nullable|string|max:10',
            'status_aktif' => 'required|in:0,1',
        ], [
            'nip.unique'   => 'NIP sudah digunakan oleh pengguna lain.',
            'email.unique' => 'E-mail sudah digunakan oleh pengguna lain.',
        ]);

        $idKantah = $request->role === 'admin_kanwil' ? null : $request->id_kantah;

        $pengguna->update([
            'nip'          => $request->nip,
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'role'         => $request->role,
            'id_kantah'    => $idKantah,
            'jabatan'      => $request->jabatan,
            'pangkat'      => $request->pangkat,
            'golongan'     => $request->golongan,
            'status_aktif' => (int) $request->status_aktif,
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', "Data {$pengguna->nama_lengkap} berhasil diperbarui.");
    }

    // ── Reset kata sandi ──────────────────────────────────────
    public function resetPassword(Request $request, Pengguna $pengguna)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        $pengguna->update(['password' => Hash::make($request->password)]);

        return redirect()->route('pengguna.show', $pengguna)
            ->with('success', "Kata sandi {$pengguna->nama_lengkap} berhasil direset.");
    }

    // ── Toggle status aktif / nonaktif ────────────────────────
    public function toggleStatus(Pengguna $pengguna)
    {
        // Cegah Admin Kanwil menonaktifkan dirinya sendiri
        if ($pengguna->id_pengguna === auth()->user()->id_pengguna) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $pengguna->update(['status_aktif' => ! $pengguna->status_aktif]);

        $status = $pengguna->status_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$pengguna->nama_lengkap} berhasil {$status}.");
    }

    // ── Hapus permanen (hanya jika belum punya usulan) ────────
    public function destroy(Pengguna $pengguna)
    {
        if ($pengguna->usulan()->count() > 0) {
            return back()->with('error',
                'Akun tidak dapat dihapus karena memiliki riwayat usulan. Gunakan fitur Nonaktifkan.');
        }

        if ($pengguna->id_pengguna === auth()->user()->id_pengguna) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $pengguna->nama_lengkap;
        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', "Akun {$nama} berhasil dihapus.");
    }
}
