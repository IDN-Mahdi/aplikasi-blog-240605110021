<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penulis;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('penulis_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    public function loginAction(Request $request)
    {
        $user = Penulis::where('user_name', $request->user_name)
                       ->where('password', $request->password)
                       ->first();

        if ($user) {
            session([
                'penulis_id' => $user->id,
                'penulis_nama' => $user->nama_depan . ' ' . $user->nama_belakang,
                'penulis_inisial' => substr($user->nama_depan, 0, 1)
            ]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout()
    {
        session()->forget(['penulis_id', 'penulis_nama', 'penulis_inisial']);
        return redirect('/');
    }
}