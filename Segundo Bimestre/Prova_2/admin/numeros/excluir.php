<?php
require '../../includes/auth.php'; exigir_admin('../login.php'); validar_post();
require '../../config/conexao.php';
$raiz = '../../';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $pdo->prepare("SELECT titulo FROM numeros WHERE id=:id"); $st->bindValue(':id', $id, PDO::PARAM_INT); $st->execute();
$n = $st->fetch();
if (!$n) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $pdo->prepare("DELETE FROM numeros WHERE id=:id"); $d->bindValue(':id', $id, PDO::PARAM_INT); $d->execute();
    header('Location: index.php?msg=' . urlencode('Número excluído.')); exit;
}
$titulo = 'Excluir número'; include '../../includes/header.php';
?>
<h1>Excluir número de rua</h1>
<div class="card"><p>Deseja realmente excluir <strong><?= e($n['titulo']) ?></strong>?</p>
<form method="post"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>">
<button class="btn perigo" type="submit">Sim, excluir</button> <a class="btn sec" href="index.php">Cancelar</a></form></div>
<?php include '../../includes/footer.php'; ?>
