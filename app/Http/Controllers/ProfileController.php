<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit() { return view('profile'); }

    public function update(Request $r)
    {
        $u = $r->user();
        $d = $r->validate(['name' => 'required|max:120', 'email' => ['required', 'email', Rule::unique('users')->ignore($u->id)], 'phone' => 'nullable|max:30',
            'current_password' => 'nullable|required_with:password|current_password', 'password' => 'nullable|min:10|confirmed']);
        $u->fill(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? null]);
        if (!empty($d['password'])) $u->password = $d['password'];
        $u->save();
        return back()->with('ok', 'Profil mis à jour.');
    }
}
