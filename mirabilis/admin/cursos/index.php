<?php
require '../../includes/auth.php'; exigir_admin('../login.php'); validar_post();
require '../../config/conexao.php';
$raiz='../../'; $titulo='Especialidades';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $erro=''; $msg='';
    try {
        if (($_POST['acao']??'')==='adicionar') {
            $nome=trim($_POST['nome']??'');
            if ($nome==='' || mb_strlen($nome)>60) $erro='Informe um nome de até 60 caracteres.';
            else { $st=$pdo->prepare('INSERT INTO especialidades (nome, exige_maquiagem) VALUES (?,?)'); $st->execute([$nome,0]); $msg='Especialidade cadastrada!'; }
        } elseif (($_POST['acao']??'')==='excluir') {
            $id=(int)($_POST['id']??0);
            $st=$pdo->prepare('DELETE FROM especialidades WHERE id=? AND NOT EXISTS (SELECT 1 FROM artistas WHERE especialidade_id=?)');
            $st->execute([$id,$id]);
            if ($st->rowCount()) $msg='Especialidade excluída!'; else $erro='Especialidade inexistente ou com alunos cadastrados. A exclusão não é permitida.';
        }
    } catch(PDOException $e) {
        if (($e->errorInfo[1]??0)==1062) $erro='Já existe uma especialidade com esse nome.';
        elseif (($e->errorInfo[1]??0)==1451) $erro='A especialidade possui alunos cadastrados.';
        else { error_log($e->getMessage()); $erro='Não foi possível concluir a operação.'; }
    }
    header('Location: index.php?'.http_build_query(['msg'=>$msg,'erro'=>$erro])); exit;
}
$especialidades=$pdo->query('SELECT e.id,e.nome,COUNT(a.id) AS total FROM especialidades e LEFT JOIN artistas a ON a.especialidade_id=e.id GROUP BY e.id,e.nome ORDER BY e.nome')->fetchAll();
include '../../includes/header.php';
?>
<span class="eyebrow">Secretaria / Formação</span><h1>Especialidades</h1><p class="section-intro">Gerencie as especialidades da universidade. Especialidades com alunos ativos ou inativos não podem ser excluídos.</p>
<?php if (!empty($_GET['msg'])): ?><div class="ok"><?= e($_GET['msg']) ?></div><?php endif; ?>
<?php if (!empty($_GET['erro'])): ?><div class="erros"><?= e($_GET['erro']) ?></div><?php endif; ?>
<form method="post" class="card"><?= csrf_campo() ?><input type="hidden" name="acao" value="adicionar"><h3>Nova especialidade</h3><div class="campo"><label for="nome">Nome da especialidade</label><input id="nome" name="nome" maxlength="60" required></div><button class="btn" type="submit">Adicionar especialidade</button></form>
<div class="tabela-wrap" style="margin-top:24px"><table><thead><tr><th>Especialidade</th><th>Alunos cadastrados</th><th>Ações</th></tr></thead><tbody>
<?php foreach($especialidades as $c): ?><tr><td><?= e($c['nome']) ?></td><td><?= (int)$c['total'] ?></td><td><?php if ((int)$c['total']===0): ?><form method="post" onsubmit="return confirm('Excluir esta especialidade definitivamente?')"><?= csrf_campo() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn" type="submit">Excluir</button></form><?php else: ?><span class="selo">Exclusão bloqueada</span><?php endif; ?></td></tr><?php endforeach; ?>
<?php if (!$especialidades): ?><tr><td colspan="3">Nenhuma especialidade cadastrado.</td></tr><?php endif; ?></tbody></table></div>
<?php include '../../includes/footer.php'; ?>
