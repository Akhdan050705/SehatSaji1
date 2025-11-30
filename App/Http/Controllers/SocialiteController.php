<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class SocialiteController extends Controller
{
    /**
     * Mengarahkan pengguna ke halaman autentikasi Google.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menerima informasi pengguna dari Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $pelanggan = DB::table('pelanggan')->where('email', $googleUser->getEmail())->first();

            if ($pelanggan) {
                DB::table('pelanggan')->where('id', $pelanggan->id)->update([
                    'nama_lengkap' => $googleUser->getName(),
                ]);
                $pelangganId = $pelanggan->id;
                $pelangganNama = $googleUser->getName();
            } else {
                $pelangganId = DB::table('pelanggan')->insertGetId([
                    'nama_lengkap' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(16)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $pelangganNama = $googleUser->getName();
            }

            // Loginkan user ke sistem Auth Laravel menggunakan guard 'pelanggan'
            Auth::guard('pelanggan')->loginUsingId($pelangganId);

            // Buat session manual
            session([
                'pelanggan_id'   => $pelangganId,
                'pelanggan_nama' => $pelangganNama,
            ]);

            toast('Login via Google Berhasil!', 'success')->position('top-end');
            return redirect()->route('user.home');

        } catch (\Exception $e) {
            alert()->error('Login Gagal', 'Terjadi kesalahan saat mencoba login dengan Google.');
            return redirect()->route('user.login');
        }
    }
}