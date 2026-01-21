<?php
// app/core/RBAC.php

require_once __DIR__ . '/Auth.php';

class RBAC {

    public static function requireLogin() {
        if (!Auth::check()) {
            header("Location: login.php");
            exit;
        }
    }

    public static function requireRole($role) {
        self::requireLogin();
        if (Auth::user()['role'] !== $role) {
            die("❌ Access Denied");
        }
    }
}
