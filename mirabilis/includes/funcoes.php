<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// Monta a query string preservando filtros/pesquisa/ordenação
function qs(array $extra = []) {
    $p = array_merge($_GET, $extra);
    return '?' . http_build_query(array_filter($p, fn($v) => $v !== '' && $v !== null));
}

function paginacao($total, $pagina, $porPagina) {
    $paginas = (int)ceil($total / $porPagina);
    if ($paginas <= 1) return '';
    $h = '<nav class="paginacao">';
    for ($i = 1; $i <= $paginas; $i++) {
        $h .= '<a class="' . ($i == $pagina ? 'ativa' : '') . '" href="' . e(qs(['pagina' => $i])) . '">' . $i . '</a>';
    }
    return $h . '</nav>';
}
