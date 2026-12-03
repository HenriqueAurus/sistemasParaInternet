<?php
require '../../includes/auth.php'; exigir_admin('../login.php'); validar_post();
require '../../config/conexao.php';
$raiz = '../../';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $pdo->prepare("SELECT nome_artistico FROM artistas WHERE id=:id"); $st->bindValue(':id', $id, PDO::PARAM_INT); $st->execute();
$a = $st->fetch();
if (!$a) { header('Location: index.php?erro=' . urlencode('Artista não encontrado.')); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // confirmado
    try {
        $d = $pdo->prepare("DELETE FROM artistas WHERE id=:id"); $d->bindValue(':id', $id, PDO::PARAM_INT); $d->execute();
        header('Location: index.php?msg=' . urlencode('Artista excluído.'));
    } catch (PDOException $e) { header('Location: index.php?erro=' . urlencode('Não foi possível excluir o artista.')); }
    exit;
}
$titulo = 'Excluir artista'; include '../../includes/header.php';
?>
<h1>Excluir artista</h1>
<div class="card"><p>Tem certeza que deseja excluir <strong><?= e($a['nome_artistico']) ?></strong>? Esta ação não pode ser desfeita.</p>
<form method="post"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>">
<button class="btn perigo" type="submit">Sim, excluir</button> <a class="btn sec" href="index.php">Cancelar</a></form></div>
<?php include '../../includes/footer.php'; ?>
