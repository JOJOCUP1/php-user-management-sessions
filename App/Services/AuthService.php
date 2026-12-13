<?php
namespace App\Services;

use App\Core\AuthInterface;

class AuthService {

    // Accepts any object that implements AuthInterface - keeps things flexible
    public function authenticate(AuthInterface $user, $email, $password) {
        return $user->login($email, $password);
    }
}
