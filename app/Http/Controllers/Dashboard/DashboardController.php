<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Mail\AdminForgetPassword;
use App\Models\Brand;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{

    public function dashboard()
    {
        $brandsCount = Brand::active()->count();
        $productsCount = Product::active()->count();
        return view('dashboard', compact('brandsCount', 'productsCount'));
    } // End Method

    public function showLoginForm()
    {
        return view('auth.login');
    } // End Method

    public function handleLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8'],
        ]);
        $user = User::whereEmail($request->email)->first();
        if (!$user || !$user->hasRole('admin')) {
            return back()->withErrors([
                'email' => 'User not found or not an admin.',
            ])->onlyInput('email');
        }
        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }
        $request->session()->regenerate();
        return to_route('dashboard')
            ->with('success', 'You are logged in successfully.');

    } // End Method


    public function showForgetForm()
    {
        return view('auth.forgot-password');
    } // End Method

    public function handleForgetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);
        $user = User::whereEmail($request->email)->first();
        if (!$user || !$user->hasRole('admin')) {
            return back()->withErrors([
                'email' => 'User not found or not an admin.',
            ])->onlyInput('email');
        } // End Method

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        $url = route('admin.reset.password', [
            'token' => $token,
            'email' => $request->email,
        ]);
        try {
            Mail::to($user->email)->send(new AdminForgetPassword($url, $user->name));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send password reset email. Please try again later.' . $e->getMessage());
        }
        return back()->with('success', 'We have emailed your password reset link!');

    } // End Method

    public function handleResetPassword(Request $request, string $token)
    {
        $email = $request->query('email');
        $record = $this->findValidRecord($email, $token);

        if (!$record) {
            return redirect()->route('admin-forgot-password.show-form')
                ->with('error', 'Invalid or expired password reset token.');
        }

        return view('auth.reset-password', [
            'email' => $email,
            'token' => $token,
//            'resetRoute' => 'admin.reset.password.update',
        ]);
    } // End Method

    public function updateResetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::whereEmail($request->email)->first();

        if (!$this->findValidRecord($request->email, $request->token)) {
            return back()->withErrors(['email' => 'Invalid or expired password reset token.'])->onlyInput('email');
        }

        if (!$user || !$user->hasRole('admin')) {
            return back()->withErrors([
                'email' => 'User not found or not an admin.',
            ])->onlyInput('email');
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('admin.login.form')->with('success', 'Password reset successfully.');

    } // End Method


    public function findValidRecord(?string $email, string $token)
    {
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record || !Hash::check($token, $record->token)) {
            return null;
        }
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            return null;
        }
        return $record;
    }// End Method
}
