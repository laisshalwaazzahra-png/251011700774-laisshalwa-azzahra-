<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function login(Request $r)
    {
        $c = $r->validate(['username'=>'required','password'=>'required'], ['username.required'=>'Username wajib diisi.','password.required'=>'Password wajib diisi.']);
        if (Auth::attempt($c, $r->boolean('remember'))) {
            $r->session()->regenerate();
            return redirect()->intended(route('agenda.index'))->with('success','Selamat datang, '.Auth::user()->name.'!');
        }
        return back()->withErrors(['username'=>'Username atau password salah.'])->onlyInput('username');
    }
    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
