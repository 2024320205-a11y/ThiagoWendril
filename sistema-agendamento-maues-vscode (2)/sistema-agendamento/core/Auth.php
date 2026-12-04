<?php
class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }
    public static function check(): bool { return self::user() !== null; }
    public static function isAdmin(): bool { return (self::user()['tipo'] ?? '') === 'administrador'; }
    public static function requireLogin(): void { if (!self::check()) { Session::flash('error','Entre na sua conta para continuar.'); redirect('/login'); } }
    public static function requireAdmin(): void { self::requireLogin(); if (!self::isAdmin()) { http_response_code(403); render('errors/403'); exit; } }
    public static function login(array $user): void { session_regenerate_id(true); $_SESSION['user'] = ['id'=>(int)$user['id'],'nome'=>$user['nome'],'email'=>$user['email'],'tipo'=>$user['tipo']]; }
    public static function logout(): void { unset($_SESSION['user']); session_regenerate_id(true); }
}
