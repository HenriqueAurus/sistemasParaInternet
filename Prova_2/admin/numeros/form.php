<?php
require '../../includes/auth.php'; exigir_admin('../login.php'); validar_post();
require '../../config/conexao.php';
$raiz = '../../';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$d = ['titulo'=>'','descricao'=>'','duracao_min'=>'','local_apresentacao'=>'','artista_id'=>''];
if ($id && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $st = $pdo->prepare("SELECT * FROM numeros WHERE id=:id"); $st->bindValue(':id', $id, PDO::PARAM_INT); $st->execute();
    $d = $st->fetch();
    if (!$d) { header('Location: index.php'); exit; }
}
$artistas = $pdo->query("SELECT id, nome_artistico FROM artistas WHERE status='Ativo' ORDER BY nome_artistico")->fetchAll();
$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($d) as $c) $d[$c] = trim($_POST[$c] ?? '');
    if ($d['titulo'] === '') $erros[] = 'O título é obrigatório.';
    if ($d['local_apresentacao'] === '') $erros[] = 'O local da apresentação é obrigatório.';
    if (!ctype_digit($d['duracao_min']) || (int)$d['duracao_min'] < 1) $erros[] = 'A duração deve ser um número inteiro maior que zero.';
    // Regra 2: duração máxima de 30 minutos
    elseif ((int)$d['duracao_min'] > 30) $erros[] = 'Um número de rua não pode durar mais de 30 minutos.';
    $st = $pdo->prepare("SELECT id FROM artistas WHERE id=:i AND status='Ativo'"); $st->bindValue(':i', (int)$d['artista_id'], PDO::PARAM_INT); $st->execute();
    if (!$st->fetch()) $erros[] = 'Escolha um artista ativo como responsável.';

    if (!$erros) {
        $sql = $id
            ? "UPDATE numeros SET titulo=:t, descricao=:d, duracao_min=:du, local_apresentacao=:l, artista_id=:a WHERE id=:id"
            : "INSERT INTO numeros (titulo, descricao, duracao_min, local_apresentacao, artista_id) VALUES (:t, :d, :du, :l, :a)";
        $st = $pdo->prepare($sql);
        $st->bindValue(':t', $d['titulo']); $st->bindValue(':d', $d['descricao']); $st->bindValue(':du', (int)$d['duracao_min'], PDO::PARAM_INT);
        $st->bindValue(':l', $d['local_apresentacao']); $st->bindValue(':a', (int)$d['artista_id'], PDO::PARAM_INT);
        if ($id) $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
        header('Location: index.php?msg=' . urlencode($id ? 'Número atualizado!' : 'Número cadastrado!')); exit;
    }
}
$titulo = $id ? 'Editar número' : 'Novo número'; include '../../includes/header.php';
?>
<h1><?= $id ? 'Editar' : 'Novo' ?> número de rua</h1>
<?php if ($erros): ?><div class="erros"><strong>Corrija os problemas abaixo:</strong><ul><?php foreach ($erros as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="card"><?= csrf_campo() ?>
  <input type="hidden" name="id" value="<?= (int)$id ?>">
  <div class="campo"><label>Título *</label><input name="titulo" value="<?= e($d['titulo']) ?>"></div>
  <div class="campo"><label>Descrição</label><textarea name="descricao" rows="3"><?= e($d['descricao']) ?></textarea></div>
  <div class="campo"><label>Duração (minutos, máx. 30) *</label><input name="duracao_min" value="<?= e($d['duracao_min']) ?>"></div>
  <div class="campo"><label>Local da apresentação *</label><input name="local_apresentacao" value="<?= e($d['local_apresentacao']) ?>"></div>
  <div class="campo"><label>Artista responsável *</label><select name="artista_id"><option value="">Selecione...</option>
    <?php foreach ($artistas as $a): ?><option value="<?= $a['id'] ?>" <?= $d['artista_id']==$a['id']?'selected':'' ?>><?= e($a['nome_artistico']) ?></option><?php endforeach; ?></select></div>
  <button class="btn" type="submit">Salvar</button> <a class="btn sec" href="index.php">Cancelar</a>
</form>
<?php include '../../includes/footer.php'; ?>
