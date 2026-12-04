<?php
require_once APP_ROOT.'/modules/administracao/controllers/AdminController.php';
$router->get('/admin',[AdminController::class,'dashboard']);
