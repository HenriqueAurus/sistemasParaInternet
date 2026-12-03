<?php
require_once __DIR__.'/funcoes.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode','1');
    session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax','path'=>'/']);
    session_start();
}
function exigir_admin($login) {
    if (empty($_SESSION['admin_id'])) { header('Location: '.$login); exit; }
    header('Cache-Control: no-store');
}
function csrf_campo() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function validar_post() {
    if ($_SERVER['REQUEST_METHOD']==='POST' && (!isset($_SESSION['csrf']) || !is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf'],$_POST['csrf']))) { http_response_code(403); exit('Solicitação inválida. Recarregue a página.'); }
}
