<?php
class Notificacao { public static function all(int $id): array { $s=Database::connection()->prepare('SELECT * FROM notificacoes WHERE usuario_id=? ORDER BY criado_em DESC');$s->execute([$id]);return $s->fetchAll(); } }
