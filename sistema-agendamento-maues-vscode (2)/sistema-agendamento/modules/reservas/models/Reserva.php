<?php
class Reserva {
 public static function overlap(int $espaco,string $data,string $inicio,string $fim,?int $ignore=null): bool {
  $sql="SELECT COUNT(*) FROM reservas WHERE espaco_id=? AND data_reserva=? AND status IN ('pendente','aprovada') AND hora_inicio < ? AND hora_fim > ?"; $p=[$espaco,$data,$fim,$inicio]; if($ignore){$sql.=' AND id<>?';$p[]=$ignore;} $s=Database::connection()->prepare($sql);$s->execute($p); return (int)$s->fetchColumn()>0;
 }
 public static function create(int $user,array $d): int { $s=Database::connection()->prepare("INSERT INTO reservas (usuario_id,espaco_id,data_reserva,hora_inicio,hora_fim,finalidade,status) VALUES (?,?,?,?,?,?,'pendente')");$s->execute([$user,$d['espaco_id'],$d['data_reserva'],$d['hora_inicio'],$d['hora_fim'],$d['finalidade']]);return (int)Database::connection()->lastInsertId(); }
 public static function forUser(int $id): array { $s=Database::connection()->prepare('SELECT r.*,e.nome espaco_nome FROM reservas r JOIN espacos e ON e.id=r.espaco_id WHERE r.usuario_id=? ORDER BY r.data_reserva DESC,r.hora_inicio DESC');$s->execute([$id]);return $s->fetchAll(); }
 public static function all(?string $status=null): array { $sql='SELECT r.*,u.nome usuario_nome,e.nome espaco_nome FROM reservas r JOIN usuarios u ON u.id=r.usuario_id JOIN espacos e ON e.id=r.espaco_id'; if($status){$sql.=' WHERE r.status=?';$s=Database::connection()->prepare($sql.' ORDER BY r.data_reserva,r.hora_inicio');$s->execute([$status]);return $s->fetchAll();} return Database::connection()->query($sql.' ORDER BY r.data_reserva DESC,r.hora_inicio DESC')->fetchAll(); }
 public static function find(int $id): ?array { $s=Database::connection()->prepare('SELECT * FROM reservas WHERE id=?');$s->execute([$id]);return $s->fetch()?:null; }
 public static function changeStatus(int $id,string $status,?string $justificativa=null): void { $s=Database::connection()->prepare('UPDATE reservas SET status=?,justificativa=?,atualizado_em=NOW() WHERE id=?');$s->execute([$status,$justificativa,$id]); }
 public static function cancel(int $id,int $user): bool { $s=Database::connection()->prepare("UPDATE reservas SET status='cancelada',atualizado_em=NOW() WHERE id=? AND usuario_id=? AND status IN ('pendente','aprovada')");$s->execute([$id,$user]);return $s->rowCount()>0; }
}
