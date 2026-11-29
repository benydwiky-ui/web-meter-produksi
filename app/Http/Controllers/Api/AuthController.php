<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Models\MasterPegawai; // Tambahkan import ini

class AuthController extends Controller
{
    // 1. Fungsi Login untuk Flutter
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // Load relasi aksesSumber dan relasi pegawai (yang menghubungkan ke tbl_master_pegawai)
        $user = User::with(['aksesSumber', 'pegawai.jabatan'])->where('email', $request->email)->firstOrFail();

        if ($user->role !== 'petugas') {
            Auth::logout();
            return response()->json([
                'message' => 'Akses ditolak. Akun Admin hanya dapat login melalui Web Admin.'
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        // Siapkan data user untuk dikirim ke Flutter
        $userData = $user->toArray();
        
        // Timpa nama dengan nama asli dari tbl_master_pegawai jika ada
        if ($user->pegawai) {
            $userData['name'] = $user->pegawai->nama;
            $userData['no_hp'] = $user->pegawai->no_hp;
            $userData['jabatan'] = $user->pegawai->jabatan ? $user->pegawai->jabatan->nm_jabatan : 'Petugas';
        }

        return response()->json([
            'message' => 'Login berhasil',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $userData, // Gunakan userData yang sudah disesuaikan
            'akses_sumber' => $user->aksesSumber 
        ], 200);
    }

    // 2. Fungsi Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil'
        ], 200);
    }

    // 3. Fungsi Lupa Password (Kirim Email)
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Link reset password telah dikirim ke email Anda.'], 200);
        }

        return response()->json(['message' => 'Gagal mengirim link reset password. Pastikan email terdaftar.'], 400);
    }

    // 4. Fungsi Reset Password (Dari Link Email)
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Password berhasil diubah, silakan login kembali.'], 200);
        }

        return response()->json(['message' => 'Token tidak valid atau email salah.'], 400);
    }

    // 5. Fungsi Lihat Profil (SUDAH DISESUAIKAN)
    public function profile(Request $request)
    {
        $user = $request->user();
        
        // Ambil data pegawai dan jabatan berdasarkan fk_n_engine
        $pegawai = MasterPegawai::with('jabatan')
            ->where('n_engine', $user->fk_n_engine)
            ->first();

        // Siapkan array response dasar
        $userData = $user->load('aksesSumber')->toArray();

        // Jika data pegawai ditemukan, timpa nama, no_hp, dan tambahkan jabatan
        if ($pegawai) {
            $userData['name'] = $pegawai->nama;
            $userData['no_hp'] = $pegawai->no_hp;
            $userData['jabatan'] = $pegawai->jabatan ? $pegawai->jabatan->nm_jabatan : 'Petugas';
            $userData['n_engine'] = $pegawai->n_engine;
        }

        return response()->json([
            'message' => 'Data profil berhasil diambil',
            'user' => $userData
        ], 200);
    }

    // 6. Fungsi Edit Profil (SUDAH DISESUAIKAN)
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'password' => 'nullable|string|min:6|confirmed', 
        ]);

        // Update name dan no_hp di tabel users (sebagai fallback)
        $user->name = $request->name;
        $user->no_hp = $request->no_hp;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update juga data di tbl_master_pegawai jika ada
        $pegawai = MasterPegawai::where('n_engine', $user->fk_n_engine)->first();
        if ($pegawai) {
            $pegawai->nama = $request->name;
            $pegawai->no_hp = $request->no_hp;
            $pegawai->save();
        }

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user' => $user
        ], 200);
    }
}