<?php
require_once APP_ROOT.'/modules/relatorios/controllers/RelatorioController.php';
$router->get('/admin/relatorios',[RelatorioController::class,'index']);
