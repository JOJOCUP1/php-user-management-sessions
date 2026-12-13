<?php
namespace App\Core;

// Base class - cannot be instantiated directly, only extended
abstract class AbstractUser {

    protected $name;
    protected $email;
    protected $password;

    public function __construct($name, $email, $password) {
        $this->name     = $name;
        $this->email    = $email;
        // Passwords must never be stored as plain text
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getName()  { return $this->name; }
    public function getEmail() { return $this->email; }

    // Each child class decides what role it represents
    abstract public function userRole();
}
