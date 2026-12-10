<?php
require '../includes/auth.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
validar_post(); $erro='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (($_SESSION['bloqueado_ate']??0)>time()) { $erro='Muitas tentativas. Tente novamente em um minuto.'; }
    else {
        require '../config/conexao.php';
        try {
            $st=$pdo->prepare('SELECT id, usuario, senha_hash FROM administradores WHERE usuario = ?');
            $st->execute([trim((string)($_POST['usuario']??''))]); $admin=$st->fetch();
            if ($admin && password_verify((string)($_POST['senha']??''),$admin['senha_hash'])) {
                session_regenerate_id(true); $_SESSION=['admin_id'=>$admin['id'],'admin_usuario'=>$admin['usuario']]; header('Location: dashboard.php'); exit;
            }
            $_SESSION['tentativas']=($_SESSION['tentativas']??0)+1;
            if ($_SESSION['tentativas']>=5) { $_SESSION['bloqueado_ate']=time()+60; $_SESSION['tentativas']=0; }
            $erro='Usuário ou senha inválidos.';
        } catch(PDOException $e) { $erro='Não foi possível acessar a conta. Verifique a instalação do banco de dados.'; }
    }
}
$raiz='../'; $titulo='Acesso administrativo'; include '../includes/header.php';
?>
<section class="login-layout"><div class="login-art"><span class="eyebrow">Universidade Houdini / Secretaria</span><h1>Por trás<br>do espetáculo.</h1><p>Espaço reservado à equipe responsável pela gestão acadêmica.</p></div><div class="login-panel"><span class="eyebrow">Acesso restrito</span><h2>Entrar</h2><p>Utilize suas credenciais administrativas.</p><?php if($erro): ?><p class="erros" role="alert"><?= e($erro) ?></p><?php endif; ?><form method="post"><?= csrf_campo() ?><div class="campo"><label for="usuario">Usuário</label><input id="usuario" name="usuario" autocomplete="username" required></div><div class="campo"><label for="senha">Senha</label><input id="senha" type="password" name="senha" autocomplete="current-password" required></div><button class="btn" type="submit">Acessar painel</button></form><a class="text-link" href="../index.php">Voltar ao portal</a></div></section>
<?php include '../includes/footer.php'; ?>
