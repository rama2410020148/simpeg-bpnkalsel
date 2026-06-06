<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller {
    public function showLogin(){return view('auth.login');}
    public function login(Request $request){
        $request->validate(['nip'=>'required|string','password'=>'required|string']);
        if(Auth::attempt(['nip'=>$request->nip,'password'=>$request->password])){
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['nip'=>'NIP atau kata sandi salah.'])->onlyInput('nip');
    }
    public function logout(Request $request){
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
