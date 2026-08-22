<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle(){
        return Socialite::driver('google')->redirect();
    }
    public function handleGoogleCallback(){
    try {
        $googleUser = Socialite::driver('google')->user();
        $user = User::where('email',
            $googleUser->getEmail())->first();
        if (!$user) {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => bcrypt(Str::random(16)),
            ]);
        }
        Auth::login($user);
        return redirect()->intended('/admin/cursos');
    } catch (Exception $e) {
        return redirect('/login')->with('error', 'Falha ao autenticar com o Google.');
    }
    }
}
