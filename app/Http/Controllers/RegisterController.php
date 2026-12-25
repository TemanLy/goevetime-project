<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $phone = preg_replace('/[\s\-]/', '', (string) $request->input('phone'));
        $request->merge(['phone' => preg_replace('/^(\+62|62)/', '0', $phone)]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^08[0-9]{7,12}$/', 'unique:users,phone'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'agree_terms' => ['accepted'],],[
            'phone.regex' => 'Nomor HP harus Menggunakan format 08xxxxxxxxxx.',
            'phone.unique' => 'Nomor HP ini sudah terdaftar.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung kombinasi antara huruf dan angka.',
            'password.numbers' => 'Password harus mengandung kombinasi antara huruf dan angka.',
            'password.confirmed' => 'Ulangi password tidak sama.',
            'agree_terms.accepted' => 'Centang persetujuan syarat sewa dulu.',]);


        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => $data['password'], 
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil terdaftar. Silakan masuk.');

        return redirect()->route('home');
    }
}