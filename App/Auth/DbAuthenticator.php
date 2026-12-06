<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class DbAuthenticator
 *
 * @package App\Auth
 */
class DbAuthenticator extends SessionAuthenticator
{
protected function authenticate(string $login, string $password): ?IIdentity
    {
        $users = User::getAll('login = ?', [$login]);

        if (count($users) === 1) {
            $user = $users[0];
            if (password_verify($password, $user->getPassword())) {
                return $user;
            }
        }

        return null;
    }
}
