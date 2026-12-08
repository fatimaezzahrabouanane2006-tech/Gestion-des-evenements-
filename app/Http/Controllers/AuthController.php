<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($c + ['is_active' => true], $r->boolean('remember')))
            return back()->withErrors(['email' => 'Identifiants incorrects ou compte désactivé.'])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    public function register(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:120', 'email' => 'required|email|max:190|unique:users', 'phone' => 'nullable|max:30',
            'password' => 'required|confirmed|min:10', 'terms' => 'accepted']);
        $u = new User(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null, 'password' => $d['password'], 'is_active' => true]);
        $u->role = 'participant';
        $u->save();
        Auth::login($u);
        $r->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
