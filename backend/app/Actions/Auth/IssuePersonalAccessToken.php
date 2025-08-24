<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Support\Carbon;

final class IssuePersonalAccessToken
{
    /**
     * @param string[] $abilities
     * @return array{token:string, token_type:string, expires_at:string}
     */
    public function __invoke(User $user, string $name, array $abilities = ['*'], int $ttlDays = 7): array
    {
        $expiresAt = now()->addDays($ttlDays);

        $plain = $user->createToken(
            name: $name,
            abilities: $abilities,
            expiresAt: $expiresAt
        )->plainTextToken;

        return [
            'token'      => $plain,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
        ];
    }
}
