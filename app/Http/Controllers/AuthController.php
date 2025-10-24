<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pet;

class AuthController extends Controller
{
    public function showRegister() {
        return view('register');
    }

    public function register(Request $request) {
//        $validated = $request->validate([
//            'email' => 'required|string|max:100',
//            'password' => 'required|string|min:6',
//            'avatar_url' => 'nullable|image|max:2048',
//        ]);

        $user = new User();
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->id_user_role = 2; // либо твой дефолт

        // ======= Сохранить файл =======
        if ($request->hasFile('avatar_url')) {
            $filename = time().'_'.$request->file('avatar_url')->getClientOriginalName();
            $path = $request->file('avatar_url')->storeAs('avatars', $filename, 'public');
            $user->avatar_url = '/storage/'.$path;
        } else {
            $user->avatar_url = null;
        }
        // ==============================

        // Сохраняем питомца (если заполнены поля)
        if ($request->pet_name) {
            $pet = new \App\Models\Pet();
            $pet->id_user = $user->id_user;
            $pet->name = $request->pet_name;
            $pet->breed_category = $request->pet_breed;
            $pet->notes = $request->pet_notes;
            $pet->save();
        }

        $user->save();

//        Auth::login($user);
        return redirect('/');
    }


    public function showLogin() {
        return view('login');
    }

    public function login(Request $request) {
        $credentials = [
            'login' => $request->login, // или email, если в твоей базе логин = email
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/profile');
        }
        return back()->withErrors(['login' => 'Неправильный логин или пароль!']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function profile() {
        $user = Auth::user();
        $pets = Pet::where('id_user', $user->id_user)->get();
        return view('profile', compact('user', 'pets'));
    }
}

