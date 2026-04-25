<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LegacyPasswordVerifier
{
    public function attempt(User $user, string $plainPassword): bool
    {
        if (Hash::check($plainPassword, $user->password)) {
            return true;
        }

        if (! $this->matchesLegacyHash($user, $plainPassword)) {
            return false;
        }

        $user->forceFill([
            'password' => Hash::make($plainPassword),
            'legacy_password' => null,
            'legacy_salt' => null,
            'legacy_algorithm' => null,
            'last_login_at' => now(),
        ])->save();

        return true;
    }

    private function matchesLegacyHash(User $user, string $plainPassword): bool
    {
        if (! $user->legacy_password) {
            return false;
        }

        $algorithm = strtolower((string) ($user->legacy_algorithm ?: 'sha1'));

        if ($algorithm !== 'sha1') {
            return false;
        }

        return sha1(($user->legacy_salt ?? '').$plainPassword) === $user->legacy_password;
    }
}
