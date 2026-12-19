<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TripPlan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm(): View
    {
        return view('auth.login');
    }

    public function registerForm(): View
    {
        return view('auth.register');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        $this->claimGuestRecords($request, Auth::user());

        return redirect()->intended(route('home'));
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        $this->claimGuestRecords($request, $user);

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function claimGuestRecords(Request $request, User $user): void
    {
        Booking::whereIn('id', array_values($request->session()->get('booking_ids', [])))->whereNull('user_id')->update(['user_id' => $user->id]);
        TripPlan::whereIn('id', array_values($request->session()->get('plan_ids', [])))->whereNull('user_id')->update(['user_id' => $user->id]);
    }

    public function profile(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => ['required', 'email', Rule::unique('users')->ignore($request->user())], 'current_password' => 'required|current_password', 'password' => ['nullable', 'confirmed', Password::min(8)]]);
        $request->user()->update(array_filter(Arr::only($data, ['name', 'email', 'password'])));

        return back()->with('status', 'Account updated.');
    }
}
