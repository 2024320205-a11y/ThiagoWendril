<?php
require_once APP_ROOT.'/modules/espacos/models/Espaco.php';
class EspacoController {
 public static function index(): void { render('espacos.views.index',['espacos'=>Espaco::all()]); }
 public static function show(): void { $id=(int)($_GET['id']??0);$e=Espaco::find($id);if(!$e||!$e['ativo']){http_response_code(404);render('errors/404');return;}render('espacos.views.show',['espaco'=>$e]); }
 public static function admin(): void { Auth::requireAdmin();render('espacos.views.admin',['espacos'=>Espaco::all(false)]); }
 public static function save(): void { Auth::requireAdmin();verify_csrf();$d=$_POST;$required=['nome','categoria','localizacao','hora_abertura','hora_fechamento'];foreach($required as $f)if(trim($d[$f]??'')===''){Session::flash('error','Preencha os campos obrigatórios.');redirect('/admin/espacos');}Espaco::save(['nome'=>trim($d['nome']),'categoria'=>$d['categoria'],'descricao'=>trim($d['descricao']??''),'localizacao'=>trim($d['localizacao']),'capacidade'=>(int)($d['capacidade']??0),'hora_abertura'=>$d['hora_abertura'],'hora_fechamento'=>$d['hora_fechamento'],'ativo'=>isset($d['ativo'])?1:0],!empty($d['id'])?(int)$d['id']:null);redirect('/admin/espacos'); }
}
