<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], $this->messages());

        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['email' => __('messages.auth_failed')])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:student,teacher'], // admin নিজে রেজিস্টার করতে পারবে না
            'password' => ['required', 'min:6', 'confirmed'],
        ], $this->messages());

        $user = User::create($data); // পাসওয়ার্ড নিজে থেকেই hash হবে

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function messages(): array
    {
        return [
            'required' => __('messages.v_required'),
            'email' => __('messages.v_email'),
            'unique' => __('messages.v_unique'),
            'min' => __('messages.v_min'),
            'confirmed' => __('messages.v_confirmed'),
            'in' => __('messages.v_required'),
        ];
    }
}
