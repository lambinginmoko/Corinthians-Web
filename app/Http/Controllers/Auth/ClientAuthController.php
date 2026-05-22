<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class ClientAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
        ]);

        if (!Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']])) {
            return back()->withErrors([
                'client_login' => 'Invalid credentials.',
            ])->withInput();
        }

        $request->session()->regenerate();
        $user = $request->user();

        if (($user->role ?? null) === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (!empty($validated['property_id'])) {
            $request->session()->put('inquiry_property_id', (int) $validated['property_id']);
        }

        if (!empty($validated['property_id'])) {
            return redirect()
                ->route('properties.show', $validated['property_id'])
                ->with('open_inquiry_modal', true)
                ->with('show_unverified_banner', !$user->hasVerifiedEmail());
        }

        return redirect()
            ->back()
            ->with('show_unverified_banner', !$user->hasVerifiedEmail());
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'client',
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        if (!empty($validated['property_id'])) {
            $request->session()->put('inquiry_property_id', (int) $validated['property_id']);
        }
        $user->sendEmailVerificationNotification();

        if (empty($validated['property_id'])) {
            return redirect()
                ->back()
                ->with('show_unverified_banner', true)
                ->with('status', 'Verification email sent. Please verify your email before submitting inquiry.');
        }

        return redirect()
            ->route('properties.show', $validated['property_id'])
            ->with('open_inquiry_modal', true)
            ->with('show_unverified_banner', true)
            ->with('status', 'Verification email sent. Please verify your email before submitting inquiry.');
    }
}
