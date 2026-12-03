<?php
require '../../includes/auth.php'; exigir_admin('../login.php');
require '../../config/conexao.php';
$raiz = '../../'; $titulo = 'Números de Rua';
$q = trim($_GET['q'] ?? ''); $art = (int)($_GET['artista'] ?? 0);
$ordens = ['titulo_asc'=>'n.titulo ASC','titulo_desc'=>'n.titulo DESC','duracao'=>'n.duracao_min ASC','recente'=>'n.criado_em DESC, n.id DESC'];
$ord = $_GET['ord'] ?? 'titulo_asc'; if (!isset($ordens[$ord])) $ord = 'titulo_asc';
$pagina = max(1, (int)($_GET['pagina'] ?? 1)); $por = 5; $offset = ($pagina - 1) * $por;

$where = []; $params = [];
if ($q !== '') { $where[] = '(n.titulo LIKE :q1 OR n.local_apresentacao LIKE :q2)'; $params[':q1'] = $params[':q2'] = "%$q%"; }
if ($art > 0) { $where[] = 'n.artista_id = :art'; $params[':art'] = $art; }
$w = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$st = $pdo->prepare("SELECT COUNT(*) FROM numeros n $w");
foreach ($params as $k => $v) $st->bindValue($k, $v); $st->execute(); $total = (int)$st->fetchColumn();

$st = $pdo->prepare("SELECT n.*, a.nome_artistico FROM numeros n JOIN artistas a ON a.id=n.artista_id $w ORDER BY {$ordens[$ord]} LIMIT :lim OFFSET :off");
foreach ($params as $k => $v) $st->bindValue($k, $v);
$st->bindValue(':lim', $por, PDO::PARAM_INT); $st->bindValue(':off', $offset, PDO::PARAM_INT); $st->execute();
$numeros = $st->fetchAll();
$artistas = $pdo->query("SELECT id, nome_artistico FROM artistas ORDER BY nome_artistico")->fetchAll();
include '../../includes/header.php';
?>
<span class="eyebrow">Secretaria / Cadastro</span><h1>Números de Rua</h1><p class="section-intro">Organize as apresentações e seus artistas responsáveis.</p>
<?php if (isset($_GET['msg'])): ?><div class="ok"><?= e($_GET['msg']) ?></div><?php endif; ?>
<a class="btn" href="form.php">+ Novo número</a>
<form class="filtros" method="get">
  <input name="q" placeholder="Buscar por título ou local" value="<?= e($q) ?>">
  <select name="artista"><option value="0">Todos os artistas</option>
    <?php foreach ($artistas as $a): ?><option value="<?= $a['id'] ?>" <?= $art==$a['id']?'selected':'' ?>><?= e($a['nome_artistico']) ?></option><?php endforeach; ?></select>
  <select name="ord">
    <option value="titulo_asc" <?= $ord=='titulo_asc'?'selected':'' ?>>Título A-Z</option>
    <option value="titulo_desc" <?= $ord=='titulo_desc'?'selected':'' ?>>Título Z-A</option>
    <option value="duracao" <?= $ord=='duracao'?'selected':'' ?>>Menor duração</option>
    <option value="recente" <?= $ord=='recente'?'selected':'' ?>>Mais recente</option>
  </select>
  <button class="btn" type="submit">Filtrar</button>
</form>
<p><?= $total ?> número(s) encontrado(s).</p>
<div class="tabela-wrap"><table>
<tr><th>Título</th><th>Artista</th><th>Local</th><th>Duração</th><th>Ações</th></tr>
<?php foreach ($numeros as $n): ?>
<tr><td><?= e($n['titulo']) ?></td><td><?= e($n['nome_artistico']) ?></td><td><?= e($n['local_apresentacao']) ?></td><td><?= (int)$n['duracao_min'] ?> min</td>
<td><a href="form.php?id=<?= (int)$n['id'] ?>">Editar</a> · <a href="excluir.php?id=<?= (int)$n['id'] ?>">Excluir</a></td></tr>
<?php endforeach; if (!$numeros): ?><tr><td colspan="5">Nenhum número encontrado.</td></tr><?php endif; ?>
</table></div>
<?= paginacao($total, $pagina, $por) ?>
<?php include '../../includes/footer.php'; ?>
