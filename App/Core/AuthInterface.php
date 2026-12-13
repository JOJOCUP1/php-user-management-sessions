<?php
namespace App\Core;

// Any class that handles authentication must follow this contract
interface AuthInterface {
    public function login($email, $password);
    public function logout();
}
