<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $rawCounts = $user->bookings()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $bookingStats = [
            'total' => $rawCounts->sum(),
            'active' => $rawCounts['active'] ?? 0,
            'pending' => $rawCounts['pending'] ?? 0,
        ];

        return view('pages.akun', compact('user', 'bookingStats'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $phone = preg_replace('/[\s\-]/', '', (string) $request->input('phone'));
        $request->merge(['phone' => preg_replace('/^(\+62|62)/', '0', $phone)]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^08[0-9]{8,11}$/', Rule::unique('users', 'phone')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'phone.regex' => 'Nomor HP harus diawali 08 dan berisi 10–13 digit.',
            'phone.unique' => 'Nomor HP ini sudah digunakan akun lain.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
        ]);

        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => strtolower(trim($data['email'])),
        ]);

        return back()->with('status', 'profile-updated');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.letters' => 'Password baru harus mengandung huruf dan angka.',
            'password.numbers' => 'Password baru harus mengandung huruf dan angka.',
            'password.confirmed' => 'Ulangi password baru tidak sama.',
        ]);

        $request->user()->update([
            'password' => $data['password'], // otomatis di-hash oleh cast model User
        ]);

        return back()->with('status', 'password-updated');
    }
}