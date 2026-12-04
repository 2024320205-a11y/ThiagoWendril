<?php
require_once APP_ROOT.'/modules/disponibilidade/models/Disponibilidade.php';require_once APP_ROOT.'/modules/espacos/models/Espaco.php';
class DisponibilidadeController {
 public static function check(): void { $space=(int)($_GET['espaco']??0);$date=$_GET['data']??date('Y-m-d');$s=Database::connection()->prepare("SELECT hora_inicio,hora_fim,status FROM reservas WHERE espaco_id=? AND data_reserva=? AND status IN ('pendente','aprovada')");$s->execute([$space,$date]);$blocks=Disponibilidade::blocks($space,$date);header('Content-Type: application/json');echo json_encode(['reservas'=>$s->fetchAll(),'bloqueios'=>$blocks]); }
 public static function admin(): void { Auth::requireAdmin();render('disponibilidade.views.admin',['espacos'=>Espaco::all()]); }
 public static function add(): void { Auth::requireAdmin();verify_csrf();$d=$_POST;if(empty($d['espaco_id'])||empty($d['data_inicio'])||empty($d['data_fim'])||$d['data_inicio']>$d['data_fim']){Session::flash('error','Informe um espaço e um período válido.');redirect('/admin/disponibilidade');}Disponibilidade::add($d);redirect('/admin/disponibilidade'); }
}
