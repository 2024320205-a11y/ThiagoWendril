<?php
require_once APP_ROOT.'/modules/notificacoes/controllers/NotificacaoController.php';
$router->get('/notificacoes',[NotificacaoController::class,'index']);
