<?php
class Espaco {
 public static function all(bool $activeOnly=true): array { $sql='SELECT * FROM espacos'.($activeOnly?' WHERE ativo=1':'').' ORDER BY nome'; return Database::connection()->query($sql)->fetchAll(); }
 public static function find(int $id): ?array { $s=Database::connection()->prepare('SELECT * FROM espacos WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null; }
 public static function save(array $d, ?int $id=null): void { $db=Database::connection(); if($id){$s=$db->prepare('UPDATE espacos SET nome=?,categoria=?,descricao=?,localizacao=?,capacidade=?,hora_abertura=?,hora_fechamento=?,ativo=? WHERE id=?');$s->execute([$d['nome'],$d['categoria'],$d['descricao'],$d['localizacao'],$d['capacidade'],$d['hora_abertura'],$d['hora_fechamento'],$d['ativo'],$id]);}else{$s=$db->prepare('INSERT INTO espacos (nome,categoria,descricao,localizacao,capacidade,hora_abertura,hora_fechamento,ativo) VALUES (?,?,?,?,?,?,?,?)');$s->execute([$d['nome'],$d['categoria'],$d['descricao'],$d['localizacao'],$d['capacidade'],$d['hora_abertura'],$d['hora_fechamento'],$d['ativo']]);} }
}
