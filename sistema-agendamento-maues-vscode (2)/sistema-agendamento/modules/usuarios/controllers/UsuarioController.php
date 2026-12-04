<?php
require_once APP_ROOT.'/modules/usuarios/models/Usuario.php';
class UsuarioController {
 public static function registerForm(): void { render('usuarios.views.register'); }
 public static function register(): void { verify_csrf(); $nome=trim($_POST['nome']??'');$email=strtolower(trim($_POST['email']??''));$senha=$_POST['senha']??'';$confirm=$_POST['confirmar_senha']??''; if($nome===''||!Validator::email($email)||strlen($senha)<8||$senha!==$confirm){Session::flash('error','Confira os dados. A senha deve ter ao menos 8 caracteres e as senhas devem coincidir.');redirect('/cadastro');} if(Usuario::findByEmail($email)){Session::flash('error','Este e-mail já está cadastrado.');redirect('/cadastro');} $id=Usuario::create($nome,$email,$senha);$u=Usuario::findByEmail($email);Auth::login($u);redirect('/minha-conta'); }
 public static function loginForm(): void { render('usuarios.views.login'); }
 public static function login(): void { verify_csrf();$u=Usuario::findByEmail(strtolower(trim($_POST['email']??'')));if(!$u||!password_verify($_POST['senha']??'',$u['senha'])){Session::flash('error','E-mail ou senha incorretos.');redirect('/login');}Auth::login($u);redirect(Auth::isAdmin()?'/admin':'/minha-conta'); }
 public static function logout(): void { verify_csrf();Auth::logout();redirect('/'); }
 public static function account(): void { Auth::requireLogin();require_once APP_ROOT.'/modules/reservas/models/Reserva.php';render('usuarios.views.account',['reservas'=>Reserva::forUser(Auth::user()['id'])]); }
}
