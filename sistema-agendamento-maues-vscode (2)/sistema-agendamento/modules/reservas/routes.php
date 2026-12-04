<?php
require_once APP_ROOT.'/modules/reservas/controllers/ReservaController.php';
$router->get('/reservas/nova',[ReservaController::class,'form']);$router->post('/reservas/criar',[ReservaController::class,'create']);$router->post('/reservas/cancelar',[ReservaController::class,'cancel']);$router->get('/admin/reservas',[ReservaController::class,'admin']);$router->post('/admin/reservas/decidir',[ReservaController::class,'decide']);
