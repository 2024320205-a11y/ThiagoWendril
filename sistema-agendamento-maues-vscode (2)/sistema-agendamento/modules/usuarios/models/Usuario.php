<?php
class Usuario {
    public static function findByEmail(string $email): ?array { $s=Database::connection()->prepare('SELECT * FROM usuarios WHERE email=? LIMIT 1'); $s->execute([$email]); return $s->fetch() ?: null; }
    public static function create(string $nome,string $email,string $senha): int { $s=Database::connection()->prepare("INSERT INTO usuarios (nome,email,senha,tipo) VALUES (?,?,?,'cidadao')"); $s->execute([$nome,$email,password_hash($senha,PASSWORD_DEFAULT)]); return (int)Database::connection()->lastInsertId(); }
    public static function all(): array { return Database::connection()->query('SELECT id,nome,email,tipo,criado_em FROM usuarios ORDER BY nome')->fetchAll(); }
}
