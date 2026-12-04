<?php
require_once APP_ROOT.'/modules/notificacoes/models/Notificacao.php';
class NotificacaoController { public static function index(): void { Auth::requireLogin();render('notificacoes.views.index',['notificacoes'=>Notificacao::all(Auth::user()['id'])]); } }
