# Universidade Houdini de Artes Performáticas
Projeto acadêmico fictício em PHP 8 e MySQL.

## Instalação no XAMPP
1. Faça backup da pasta antiga e do banco. Extraia a pasta `mirabilis` em `htdocs`.
2. Inicie Apache e MySQL.
3. Para instalação nova, importe `sql/mirabilis.sql` no phpMyAdmin. Use este script somente para banco novo.
4. Se já possui o banco `mirabilis`, importe `sql/administradores.sql` se necessário. Faça backup da tabela numeros e importe `sql/remover_numeros.sql` para remover a tabela antiga e sua chave estrangeira. Os artistas existentes são preservados. Especialidades antigas são mantidas no cadastro existente para não alterar matrículas.
5. Acesse http://localhost/mirabilis/ e clique em Área administrativa.

Usuário inicial: `admin`. Senha inicial: `Houdini@2026`. Credenciais de demonstração, não adequadas à publicação na internet. O SQL guarda apenas o hash da senha. Para trocar a senha, gere um hash com `php -r 'echo password_hash("NOVA_SENHA", PASSWORD_DEFAULT);'` e atualize `senha_hash` na tabela `administradores` pelo phpMyAdmin.

O catálogo do portal público consulta o banco. A pasta `admin/` contém login, logout, dashboard e o CRUD de artistas protegidos por sessão e tokens CSRF nos formulários de alteração. O nome interno do banco permanece `mirabilis` para compatibilidade. A limitação de tentativas é por sessão, não uma proteção robusta contra ataques distribuídos. Antes de publicar, configure HTTPS, credenciais próprias e proteção adicional contra tentativas de login.

A universidade e sua trajetória são inventadas; Harry Houdini foi uma pessoa real.

## Gestão de especialidades
Acesse Especialidades no painel. A tabela especialidades existente é utilizada; nenhuma migração é necessária. A exclusão é bloqueada se qualquer artista estiver vinculado. O catálogo público acompanha as especialidades cadastradas, exceto Malabarismo e Ventriloquia (especialidades legadas), e utiliza uma ilustração padrão para novas especialidades. Porta padrão desta versão: 3306 (altere para 3307 na escola).

A maquiagem não é mais obrigatória para nenhuma especialidade. O campo de maquiagem do artista permanece opcional (nenhuma, branca ou preta). A coluna legada exige_maquiagem é mantida por compatibilidade e não é utilizada para validar matrículas.

## Atualização de especialidades antigas
Em bancos existentes, importe `sql/atualizar_especialidades.sql` uma vez para adicionar Marionetismo e excluir Malabarismo e Ventriloquia somente quando não houver alunos vinculados. Se ainda existirem vínculos, transfira os alunos individualmente pelo painel antes de excluir a especialidade. A página pública oculta essas duas especialidades legadas mesmo enquanto houver matrículas; a secretaria continua exibindo os registros para permitir sua regularização. Não são apagados nem reclassificados alunos automaticamente.
