-- Atualização para bancos existentes. Não exclui nem altera alunos.
USE mirabilis;
START TRANSACTION;
INSERT INTO especialidades (nome, exige_maquiagem)
SELECT 'Marionetismo', 0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM especialidades WHERE nome = 'Marionetismo');

DELETE FROM especialidades
WHERE nome IN ('Malabarismo', 'Ventriloquia')
  AND NOT EXISTS (SELECT 1 FROM artistas WHERE artistas.especialidade_id = especialidades.id);
COMMIT;

-- Se houver resultados abaixo, transfira os alunos pelo painel antes de excluir a especialidade.
SELECT e.nome, COUNT(a.id) AS alunos_vinculados
FROM especialidades e LEFT JOIN artistas a ON a.especialidade_id = e.id
WHERE e.nome IN ('Malabarismo', 'Ventriloquia')
GROUP BY e.id, e.nome;
