<?php
class Disponibilidade {
 public static function blocks(int $space,string $date): array { $s=Database::connection()->prepare('SELECT * FROM indisponibilidades WHERE espaco_id=? AND data_inicio<=? AND data_fim>=?');$s->execute([$space,$date,$date]);return $s->fetchAll(); }
 public static function add(array $d): void { $s=Database::connection()->prepare('INSERT INTO indisponibilidades (espaco_id,data_inicio,data_fim,hora_inicio,hora_fim,motivo) VALUES (?,?,?,?,?,?)');$s->execute([$d['espaco_id'],$d['data_inicio'],$d['data_fim'],$d['hora_inicio']?:null,$d['hora_fim']?:null,$d['motivo']]); }
}
