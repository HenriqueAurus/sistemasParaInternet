<?php
require '../includes/auth.php'; exigir_admin('login.php');
require '../config/conexao.php';
$raiz = '../';
$titulo = 'Painel'; include '../includes/header.php';
$totArt = $pdo->query("SELECT COUNT(*) FROM artistas")->fetchColumn();
$ativos = $pdo->query("SELECT COUNT(*) FROM artistas WHERE status='Ativo'")->fetchColumn();
$mestres = $pdo->query("SELECT COUNT(*) FROM artistas WHERE nivel='Mestre'")->fetchColumn();
$porEsp = $pdo->query("SELECT e.nome, COUNT(a.id) total FROM especialidades e LEFT JOIN artistas a ON a.especialidade_id=e.id GROUP BY e.id, e.nome ORDER BY total DESC")->fetchAll();
$ultimos = $pdo->query("SELECT a.nome_artistico, a.criado_em, e.nome esp FROM artistas a JOIN especialidades e ON e.id=a.especialidade_id ORDER BY a.criado_em DESC, a.id DESC LIMIT 5")->fetchAll();
$max = max(1, ...array_column($porEsp, 'total'));
?>
<span class="eyebrow">Secretaria / Visão geral</span><h1>Painel da Universidade</h1><p class="section-intro">Acompanhe as matrículas e os artistas cadastrados.</p>
<div class="grid dashboard-kpis">
  <?php foreach ([['Artistas matriculados',$totArt],['Artistas ativos',$ativos],['Mestres',$mestres],['Artistas inativos',$totArt-$ativos]] as [$label,$value]): ?>
  <div class="card"><div class="num"><?= (int)$value ?></div><div class="kpi-label"><?= e($label) ?></div></div><?php endforeach; ?>
</div>
<div class="grid dashboard-detail">
  <section class="card"><h3>Artistas por especialidade</h3>
    <?php foreach ($porEsp as $r): ?><div class="chart-row"><div class="chart-label"><span><?= e($r['nome']) ?></span><strong><?= (int)$r['total'] ?></strong></div><div class="chart-track"><span class="chart-bar" style="width:<?= round($r['total']/$max*100) ?>%"></span></div></div><?php endforeach; ?></section>
  <section class="card"><h3>Últimos matriculados</h3><?php foreach ($ultimos as $r): ?><div class="recent-row"><?= e($r['nome_artistico']) ?><span class="selo"><?= e($r['esp']) ?></span></div><?php endforeach; if(!$ultimos): ?><p>Nenhum artista cadastrado.</p><?php endif; ?><p style="margin-top:18px"><a class="text-link" href="artistas/index.php">Ver artistas →</a></p></section>
</div>
<?php include '../includes/footer.php'; ?>
