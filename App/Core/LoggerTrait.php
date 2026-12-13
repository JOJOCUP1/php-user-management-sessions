<?php
namespace App\Core;

// Reusable logging behavior - attach to any class that needs activity tracking
trait LoggerTrait {
    public function logActivity($message) {
        $timestamp = date('Y-m-d H:i:s');
        echo "[LOG $timestamp]: $message<br>";
    }
}
