<?php
require '../../includes/auth.php'; exigir_admin('../login.php'); validar_post();
require '../../config/conexao.php';
$raiz = '../../';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$d = ['nome'=>'','nome_artistico'=>'','email'=>'','especialidade_id'=>'','nivel'=>'Aprendiz','maquiagem'=>'nenhuma','status'=>'Ativo'];

if ($id && $_SERVER['REQUEST_METHOD'] !== 'POST') {   // EDIÇÃO: busca dados e preenche o formulário
    $st = $pdo->prepare("SELECT * FROM artistas WHERE id = :id"); $st->bindValue(':id', $id, PDO::PARAM_INT); $st->execute();
    $d = $st->fetch();
    if (!$d) { header('Location: index.php?erro=' . urlencode('Artista não encontrado.')); exit; }
}
$especialidades = $pdo->query("SELECT * FROM especialidades ORDER BY nome")->fetchAll();
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($d) as $c) $d[$c] = trim($_POST[$c] ?? '');
    $espId = (int)$d['especialidade_id'];

    if ($d['nome'] === '') $erros[] = 'O nome é obrigatório.';
    if ($d['nome_artistico'] === '') $erros[] = 'O nome artístico é obrigatório.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
    if (!in_array($d['nivel'], ['Aprendiz','Performer','Mestre'])) $erros[] = 'Nível inválido.';
    if (!in_array($d['maquiagem'], ['nenhuma','branca','preta'])) $erros[] = 'Maquiagem inválida.';
    if (!in_array($d['status'], ['Ativo','Inativo'])) $erros[] = 'Status inválido.';

    $esp = null;
    if ($espId > 0) { $st = $pdo->prepare("SELECT * FROM especialidades WHERE id=:i"); $st->bindValue(':i', $espId, PDO::PARAM_INT); $st->execute(); $esp = $st->fetch(); }
    if (!$esp) $erros[] = 'Escolha uma especialidade válida.';

    // Regra 4: e-mail único
    if (!$erros) {
        $st = $pdo->prepare("SELECT id FROM artistas WHERE email = :e AND id <> :id");
        $st->bindValue(':e', $d['email']); $st->bindValue(':id', $id, PDO::PARAM_INT); $st->execute();
        if ($st->fetch()) $erros[] = 'Já existe um artista com este e-mail.';
    }
    if (!$erros) {
        $sql = $id
            ? "UPDATE artistas SET nome=:nome, nome_artistico=:na, email=:email, especialidade_id=:esp, nivel=:nivel, maquiagem=:maq, status=:status WHERE id=:id"
            : "INSERT INTO artistas (nome, nome_artistico, email, especialidade_id, nivel, maquiagem, status) VALUES (:nome, :na, :email, :esp, :nivel, :maq, :status)";
        $st = $pdo->prepare($sql);
        $st->bindValue(':nome', $d['nome']); $st->bindValue(':na', $d['nome_artistico']); $st->bindValue(':email', $d['email']);
        $st->bindValue(':esp', $espId, PDO::PARAM_INT); $st->bindValue(':nivel', $d['nivel']);
        $st->bindValue(':maq', $d['maquiagem']); $st->bindValue(':status', $d['status']);
        if ($id) $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
        header('Location: index.php?msg=' . urlencode($id ? 'Artista atualizado!' : 'Artista cadastrado!')); exit;
    }
}
$titulo = $id ? 'Editar artista' : 'Novo artista'; include '../../includes/header.php';
?>
<h1><?= $id ? 'Editar' : 'Matricular' ?> artista</h1>
<?php if ($erros): ?><div class="erros"><strong>Corrija os problemas abaixo:</strong><ul><?php foreach ($erros as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card"><?= csrf_campo() ?>
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <div class="campo"><label>Nome completo *</label><input name="nome" value="<?= e($d['nome']) ?>"></div>
  <div class="campo"><label>Nome artístico *</label><input name="nome_artistico" value="<?= e($d['nome_artistico']) ?>"></div>
  <div class="campo"><label>E-mail *</label><input name="email" value="<?= e($d['email']) ?>"></div>
  <div class="campo"><label>Especialidade *</label><select name="especialidade_id"><option value="">Selecione...</option>
    <?php foreach ($especialidades as $s): ?><option value="<?= $s['id'] ?>" <?= $d['especialidade_id'] == $s['id'] ? 'selected' : '' ?>><?= e($s['nome']) ?></option><?php endforeach; ?></select></div>
  <div class="campo"><label>Nível</label><select name="nivel"><?php foreach (['Aprendiz','Performer','Mestre'] as $n): ?><option <?= $d['nivel']==$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?></select></div>
  <div class="campo"><label>Maquiagem</label><select name="maquiagem"><?php foreach (['nenhuma','branca','preta'] as $m): ?><option <?= $d['maquiagem']==$m?'selected':'' ?>><?= $m ?></option><?php endforeach; ?></select></div>
  <div class="campo"><label>Status</label><select name="status"><?php foreach (['Ativo','Inativo'] as $s): ?><option <?= $d['status']==$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  <button class="btn" type="submit">Salvar</button> <a class="btn sec" href="index.php">Cancelar</a>
</form>
<?php include '../../includes/footer.php'; ?>
