<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirect()
    {
        /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
        $provider = Socialite::driver('google');

        return $provider->with([
            'hd' => 'uic.edu.ph',
            'prompt' => 'select_account',
        ])->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();
        $googleData = $googleUser->user;
        $email = $googleUser->getEmail();

        $isVerified = ($googleData['email_verified']
            ?? $googleData['verified_email']
            ?? false) === true;
        $hasAllowedDomain = is_string($email)
            && Str::endsWith(Str::lower($email), '@uic.edu.ph');
        $emailLocalPart = $hasAllowedDomain
            ? Str::before(Str::lower($email), '@')
            : '';
        $hasSchoolId = preg_match('/_[0-9]+$/', $emailLocalPart) === 1;
        $isEmployeeAccount = $emailLocalPart !== ''
            && ! Str::contains($emailLocalPart, '_');
        $isRecognizedAccountType = $hasSchoolId || $isEmployeeAccount;

        if (($googleData['hd'] ?? null) !== 'uic.edu.ph'
            || ! $isVerified
            || ! $hasAllowedDomain
            || ! $isRecognizedAccountType) {
            return redirect()->away(env('FRONTEND_URL', 'http://localhost:5173') . '?error=not_uic');
        }

        $facultyEmails = [];

        $user = User::firstOrNew(['email' => $email]);
        $isNewUser = ! $user->exists;

        $user->name = $googleUser->getName();
        $user->google_id = $googleUser->getId();

        if ($isNewUser) {
            $user->role = in_array(Str::lower($email), array_map(
                fn (string $facultyEmail) => Str::lower($facultyEmail),
                $facultyEmails
            ), true) || $isEmployeeAccount ? 'faculty' : 'student';
        }

        $user->save();
        Auth::login($user);

        return redirect()->away(env('FRONTEND_URL', 'http://localhost:5173'));
    }
}
