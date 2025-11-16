<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan form register.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran user baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username'   => ['required', 'string', 'max:255', 'unique:users'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'dob'        => ['nullable', 'date', 'before:today'],
            'gender'     => ['nullable', 'string', 'in:male,female,other'],
            'address'    => ['nullable', 'string', 'max:500'],
            'city'       => ['nullable', 'string', 'max:100'],
            'contact_no' => ['nullable', 'string', 'max:20'],
            'paypal_id'  => ['nullable', 'string', 'max:255'],
        ]);

        // Simpan data user dengan role default 'customer'
        $user = User::create([
            'username'   => $request->username,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'customer',
            'dob'        => $request->dob,
            'gender'     => $request->gender,
            'address'    => $request->address,
            'city'       => $request->city,
            'contact_no' => $request->contact_no,
            'paypal_id'  => $request->paypal_id,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect ke dashboard customer
        return redirect()->route('customer.dashboard');
    }
}
