<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

final class LoginUser
{
    public function __invoke(string $email, string $password, bool $remember = false): User
    {
        $key = $this->throttleKey($email);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw new AuthenticationException(__('auth.throttle', ['seconds' => $seconds]));
        }

        if (!Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            RateLimiter::hit($key, 60);
            throw new AuthenticationException(__('auth.failed'));
        }

        RateLimiter::clear($key);

        request()->session()?->regenerate();

        /** @var User $user */
        $user = Auth::user();
        return $user;
    }

    private function throttleKey(?string $email): string
    {
        $mail = Str::lower((string) $email);
        $ip   = request()->ip() ?? '0.0.0.0';
        return $mail.'|'.$ip;
    }

}
