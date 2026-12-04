<?php
require_once APP_ROOT.'/modules/espacos/controllers/EspacoController.php';
$router->get('/espacos',[EspacoController::class,'index']);$router->get('/espaco',[EspacoController::class,'show']);$router->get('/admin/espacos',[EspacoController::class,'admin']);$router->post('/admin/espacos/salvar',[EspacoController::class,'save']);
