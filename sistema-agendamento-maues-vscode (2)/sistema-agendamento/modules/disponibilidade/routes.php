<?php
require_once APP_ROOT.'/modules/disponibilidade/controllers/DisponibilidadeController.php';
$router->get('/api/disponibilidade',[DisponibilidadeController::class,'check']);$router->get('/admin/disponibilidade',[DisponibilidadeController::class,'admin']);$router->post('/admin/disponibilidade/bloquear',[DisponibilidadeController::class,'add']);
