<?php
require_once APP_ROOT.'/modules/usuarios/controllers/UsuarioController.php';
$router->get('/cadastro',[UsuarioController::class,'registerForm']);$router->post('/cadastro',[UsuarioController::class,'register']);$router->get('/login',[UsuarioController::class,'loginForm']);$router->post('/login',[UsuarioController::class,'login']);$router->post('/logout',[UsuarioController::class,'logout']);$router->get('/minha-conta',[UsuarioController::class,'account']);
