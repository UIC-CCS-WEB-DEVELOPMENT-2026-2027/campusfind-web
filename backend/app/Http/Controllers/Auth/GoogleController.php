<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with([
                'hd' => 'uic.edu.ph',
                'prompt' => 'select_account',
            ])
            ->redirect();
    }

    public function callback(Request $request)
    {
        $googleUser = Socialite::driver('google')->user();
        $googleData = $googleUser->user;

        $email = Str::lower($googleUser->getEmail() ?? '');

        $isVerified = ($googleData['email_verified']
            ?? $googleData['verified_email']
            ?? false) === true;

        $hasAllowedDomain = Str::endsWith($email, '@uic.edu.ph');

        $emailLocalPart = $hasAllowedDomain
            ? Str::before($email, '@')
            : '';

        $hasSchoolId = preg_match('/_[0-9]+$/', $emailLocalPart) === 1;

        $isEmployeeAccount = $emailLocalPart !== ''
            && ! Str::contains($emailLocalPart, '_');

        $isRecognizedAccountType = $hasSchoolId || $isEmployeeAccount;

        if (($googleData['hd'] ?? null) !== 'uic.edu.ph'
            || ! $isVerified
            || ! $hasAllowedDomain
            || ! $isRecognizedAccountType) {
            return redirect()->away(
                rtrim(env('FRONTEND_URL', 'http://localhost:5173'), '/')
                . '?error=not_uic'
            );
        }

        $user = User::firstOrNew(['email' => $email]);

        $isNewUser = ! $user->exists;

        $user->name = $googleUser->getName() ?: $email;
        $user->google_id = $googleUser->getId();

        if ($isNewUser) {
            $user->role = $isEmployeeAccount ? 'faculty' : 'student';
        }

        $user->save();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->away(
            rtrim(env('FRONTEND_URL', 'http://localhost:5173'), '/')
        );
    }
}
