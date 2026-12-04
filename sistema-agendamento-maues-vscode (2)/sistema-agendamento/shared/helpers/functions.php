<?php
function redirect(string $path): never { header('Location: ' . BASE_URL . $path); exit; }
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function render(string $view, array $data=[]): void { extract($data); $viewFile=APP_ROOT.'/modules/'.str_replace('.', '/', $view).'.php'; if (!is_file($viewFile)) $viewFile=APP_ROOT.'/shared/views/'.$view.'.php'; require APP_ROOT.'/shared/layouts/header.php'; if (is_file($viewFile)) require $viewFile; else echo '<main class="container"><h1>Conteúdo indisponível</h1></main>'; require APP_ROOT.'/shared/layouts/footer.php'; }
function csrf_field(): string { if (empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return '<input type="hidden" name="_csrf" value="'.e($_SESSION['_csrf']).'">'; }
function verify_csrf(): void { if (!hash_equals($_SESSION['_csrf'] ?? '', $_POST['_csrf'] ?? '')) { http_response_code(419); exit('Sessão expirada. Atualize a página e tente novamente.'); } }
function notify_user(int $userId, string $titulo, string $mensagem): void { $s=Database::connection()->prepare('INSERT INTO notificacoes (usuario_id,titulo,mensagem) VALUES (?,?,?)'); $s->execute([$userId,$titulo,$mensagem]); }
