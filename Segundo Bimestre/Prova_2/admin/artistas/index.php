<?php
require '../../includes/auth.php'; exigir_admin('../login.php');
require '../../config/conexao.php';
$raiz = '../../'; $titulo = 'Artistas';

$q = trim($_GET['q'] ?? '');
$esp = (int)($_GET['esp'] ?? 0);
$ordens = ['nome_asc'=>'a.nome ASC','nome_desc'=>'a.nome DESC','antigo'=>'a.criado_em ASC, a.id ASC','recente'=>'a.criado_em DESC, a.id DESC'];
$ord = $_GET['ord'] ?? 'nome_asc'; if (!isset($ordens[$ord])) $ord = 'nome_asc';
$pagina = max(1, (int)($_GET['pagina'] ?? 1)); $por = 5; $offset = ($pagina - 1) * $por;

$where = []; $params = [];
if ($q !== '') { $where[] = '(a.nome LIKE :q1 OR a.nome_artistico LIKE :q2 OR a.email LIKE :q3)'; $params[':q1'] = $params[':q2'] = $params[':q3'] = "%$q%"; }
if ($esp > 0) { $where[] = 'a.especialidade_id = :esp'; $params[':esp'] = $esp; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM artistas a $w");
foreach ($params as $k => $v) $st->bindValue($k, $v);
$st->execute(); $total = (int)$st->fetchColumn();

$st = $pdo->prepare("SELECT a.*, e.nome esp FROM artistas a JOIN especialidades e ON e.id=a.especialidade_id $w ORDER BY {$ordens[$ord]} LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) $st->bindValue($k, $v);
$st->bindValue(':lim', $por, PDO::PARAM_INT); $st->bindValue(':off', $offset, PDO::PARAM_INT);
$st->execute(); $artistas = $st->fetchAll();
$especialidades = $pdo->query("SELECT id, nome FROM especialidades ORDER BY nome")->fetchAll();

include '../../includes/header.php';
?>
<span class="eyebrow">Secretaria / Cadastro</span><h1>Artistas</h1><p class="section-intro">Consulte, matricule e atualize os artistas da academia.</p>
<?php if (isset($_GET['msg'])): ?><div class="ok"><?= e($_GET['msg']) ?></div><?php endif; ?>
<?php if (isset($_GET['erro'])): ?><div class="erros"><?= e($_GET['erro']) ?></div><?php endif; ?>
<a class="btn" href="form.php">+ Novo artista</a>
<form class="filtros" method="get">
  <input type="text" name="q" placeholder="Buscar por nome, nome artístico ou e-mail" value="<?= e($q) ?>">
  <select name="esp"><option value="0">Todas as especialidades</option>
    <?php foreach ($especialidades as $e): ?><option value="<?= $e['id'] ?>" <?= $esp == $e['id'] ? 'selected' : '' ?>><?= e($e['nome']) ?></option><?php endforeach; ?>
  </select>
  <select name="ord">
    <option value="nome_asc" <?= $ord=='nome_asc'?'selected':'' ?>>Nome A-Z</option>
    <option value="nome_desc" <?= $ord=='nome_desc'?'selected':'' ?>>Nome Z-A</option>
    <option value="antigo" <?= $ord=='antigo'?'selected':'' ?>>Mais antigo</option>
    <option value="recente" <?= $ord=='recente'?'selected':'' ?>>Mais recente</option>
  </select>
  <button class="btn" type="submit">Filtrar</button>
</form>
<p><?= $total ?> artista(s) encontrado(s).</p>
<div class="tabela-wrap"><table>
<tr><th>Nome</th><th>Nome artístico</th><th>E-mail</th><th>Especialidade</th><th>Nível</th><th>Maquiagem</th><th>Status</th><th>Ações</th></tr>
<?php foreach ($artistas as $a): ?>
<tr><td><?= e($a['nome']) ?></td><td><?= e($a['nome_artistico']) ?></td><td><?= e($a['email']) ?></td>
<td><?= e($a['esp']) ?></td><td><span class="selo"><?= e($a['nivel']) ?></span></td><td><?= e($a['maquiagem']) ?></td><td><?= e($a['status']) ?></td>
<td><a href="form.php?id=<?= (int)$a['id'] ?>">Editar</a> · <a href="excluir.php?id=<?= (int)$a['id'] ?>">Excluir</a></td></tr>
<?php endforeach; if (!$artistas): ?><tr><td colspan="8">Nenhum artista encontrado.</td></tr><?php endif; ?>
</table></div>
<?= paginacao($total, $pagina, $por) ?>
<?php include '../../includes/footer.php'; ?>
