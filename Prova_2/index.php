<?php
$titulo='Início';
$catalogo=[]; $catalogoErro=false;
$artes=[
 'Mágica de Rua'=>['magica.jpg','Ilusionismo','A técnica por trás do impossível.'],
 'Mímica'=>['mimica.png','Mímica','O corpo como linguagem.'],
 'Marionetismo'=>['marionetista.jpg','Marionetismo','A arte de dar vida aos bonecos.'],
 'Estátua Viva'=>['estatua.jpg','Estátua viva','Presença, imobilidade e expressão.'],
 'Palhaçaria'=>['palhacaria.jpg','Palhaçaria','Improviso e encontro com o público.']
];
try {
    require __DIR__.'/config/conexao.php';
    // Especialidades legadas ficam fora do portal, mas podem permanecer na secretaria enquanto houver alunos vinculados.
    foreach ($pdo->query("SELECT nome FROM especialidades WHERE nome NOT IN ('Malabarismo', 'Ventriloquia') ORDER BY id") as $curso) {
        $catalogo[]=$artes[$curso['nome']]??['curso-padrao.svg',$curso['nome'],'Conheça esta área de formação artística.'];
    }
} catch (PDOException $e) { $catalogoErro=true; error_log($e->getMessage()); }
include 'includes/header.php';
?>
<section class="hero" id="origem"><div class="hero-copy"><span class="eyebrow">Universidade Houdini · Artes performáticas</span><h1>O impossível<br>também se <em>aprende.</em></h1><p>Uma universidade dedicada àqueles que fazem do mundo um palco. Fundada, em nossa história fictícia, pelo ilusionista Harry Houdini.</p><div class="actions"><a class="btn" href="#historia">Descubra nossa história</a><a class="text-link" href="#formacao">Conheça a formação</a></div></div><figure class="poster"><img src="assets/img/monociclo.webp" alt="Pintura colorida de um palhaço em um monociclo"></figure></section>
<div class="ticker"><span>Disciplina</span><span>Ilusão</span><span>Expressão</span><span>Liberdade</span></div>
<section class="section story" id="historia"><div class="story-heading"><span class="eyebrow">Capítulo I / A origem</span><h2>Antes da universidade,<br>havia um artista.</h2><figure><img src="assets/img/escape.svg" alt="Ilustração de correntes abertas e uma chave"><figcaption>O escapismo como metáfora da liberdade artística.</figcaption></figure></div><div class="story-copy"><p class="lead">Harry Houdini fez da superação de limites a essência de sua arte.</p><p>Em nossa narrativa, durante suas viagens e apresentações, Houdini percebeu que inúmeros artistas talentosos não tinham acesso a espaços de aprendizagem. A rua era sua escola, mas raramente lhes oferecia reconhecimento.</p><p>Em 1910, decidiu reunir artistas de diferentes especialidades para criar uma instituição onde a técnica, a imaginação e a liberdade de expressão pudessem caminhar juntas. Nascia a Universidade Houdini de Artes Performáticas.</p><p>O que começou como um pequeno círculo de aprendizes tornou-se um espaço de transmissão de conhecimento entre gerações.</p></div></section>
<section class="section"><span class="eyebrow">Capítulo II / O legado</span><h2>Uma história em três atos.</h2><div class="timeline"><article><strong>1910</strong><h3>A fundação</h3><p>Surge a primeira escola dedicada aos artistas sem palco.</p></article><article><strong>1926</strong><h3>O legado</h3><p>Os mestres dão continuidade ao projeto educacional após a morte do fundador.</p></article><article><strong>Hoje</strong><h3>Uma nova geração</h3><p>A instituição preserva a tradição enquanto acolhe novas linguagens artísticas.</p></article></div><p class="fiction-note">A universidade, sua fundação e sua trajetória são ficcionais, inspiradas na figura histórica de Harry Houdini.</p></section>
<section class="section" id="proposito"><span class="eyebrow">Capítulo III / O propósito</span><h2>Arte sem fronteiras.</h2><div class="grid principles"><article><h3>Missão</h3><p>Democratizar o acesso às artes performáticas e formar artistas capazes de atuar com técnica, autonomia e responsabilidade.</p></article><article><h3>Visão</h3><p>Ser referência na formação e valorização das artes de rua, preservando suas tradições e incentivando a inovação.</p></article><article><h3>Objetivo</h3><p>Transformar o talento em profissão, aproximando artistas e comunidades por meio de experiências culturais acessíveis.</p></article></div></section>
<section class="section" id="formacao"><div class="section-head"><div><span class="eyebrow">Capítulo IV / Formação</span><h2>Muitas maneiras de criar.</h2></div><p>A técnica muda. O compromisso com a arte permanece.</p></div><?php if ($catalogoErro): ?><p>O catálogo está temporariamente indisponível.</p><?php elseif (!$catalogo): ?><p>Nenhuma especialidade disponível no momento.</p><?php endif; ?><div class="course-grid"><?php foreach($catalogo as $i=>[$img,$nome,$desc]): ?><article class="course"><img src="assets/img/<?= e($img) ?>" alt="" loading="lazy"><div class="course-body"><span class="eyebrow">Área <?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span><h3><?= e($nome) ?></h3><p><?= e($desc) ?></p></div></article><?php endforeach; ?></div></section>
<section class="feature"><div><span class="eyebrow">O próximo ato</span><h2>A cidade é<br>o nosso palco.</h2></div><p>Mais do que ensinar apresentações, queremos formar artistas que encontrem sua própria voz e transformem espaços cotidianos em experiências memoráveis.</p></section>
<?php include 'includes/footer.php'; ?>
