# GladGets

Projeto web simples em PHP para vitrine de produtos de tecnologia (celulares, notebooks e gadgets), com fluxo básico de cadastro, login e registro de compras.

## Sobre o projeto

O sistema foi desenvolvido com PHP procedural + MySQL e interface em HTML/CSS com Materialize.
O ponto de entrada da aplicação é `index.php`, que renderiza páginas diferentes via parâmetro `p` na URL.

## Funcionalidades atuais

- Exibição de categorias e páginas de produtos:
  - Novidades
  - Gadgets
  - Notebooks
  - Celulares
- Cadastro de usuário
- Login de usuário
- Registro de compra vinculado ao e-mail do usuário
- Área de usuário (`Dashboard`) com listagem de compras realizadas

## Estrutura principal

- `index.php`: roteador principal por query string (`?p=...`)
- `topo.php` / `rodape.php`: layout base e assets globais
- `meio.php`: conteúdo inicial (home)
- `pages/`: páginas de produtos e novidades
- `login/`: cadastro, login e conexão com banco
- `user/`: páginas pós-login e confirmação de compra
- `css/`: estilos do projeto
- `img/`: imagens e banners
- `db.sql`: script com estrutura inicial do banco

## Requisitos

- PHP 7.4+ (recomendado PHP 8+)
- MySQL/MariaDB
- Servidor local (Laragon, XAMPP, WAMP etc.)
- Navegador web

## Como executar localmente

### 1) Clonar/copiar o projeto

Coloque a pasta do projeto dentro do diretório público do seu servidor local (ex.: `C:\laragon\www\gladgets`).

### 2) Criar o banco de dados

No MySQL, crie o banco:

```sql
CREATE DATABASE gladgets;
```

Depois importe o arquivo `db.sql`.

### 3) Configurar conexão

Edite `login/conexao.php` conforme seu ambiente:

- Host: `localhost`
- Usuário: `root` (ou o seu)
- Senha: conforme sua instalação
- Banco: `gladgets`

### 4) Iniciar servidor e acessar

- Inicie Apache/Nginx + MySQL no seu ambiente local.
- Acesse no navegador:

```text
http://localhost/gladgets/
```

## Rotas principais (`index.php?p=...`)

- `p=1`: Celulares
- `p=2`: Login
- `p=3`: Cadastro
- `p=4`: Home do usuário (dashboard)
- `p=8`: Gadgets
- `p=9`: Novidades
- `p=10`: Notebooks

Sem parâmetro, a home (`meio.php`) é exibida.

## Banco de dados

O projeto utiliza principalmente duas tabelas:

- `usuario`: dados de autenticação e perfil
- `compra`: registros de compras

## Observações importantes

- Atualmente as senhas usam `md5`, que **não é recomendado para produção**. O ideal é migrar para `password_hash()` e `password_verify()`.
- O projeto é acadêmico/demonstrativo e pode exigir ajustes para uso em produção (segurança, validações, tratamento de erros e organização de código).

## Melhorias sugeridas

- Migrar autenticação para hash seguro (`password_hash`)
- Usar consultas preparadas (`prepared statements`) para evitar SQL Injection
- Separar melhor responsabilidades (MVC ou camadas)
- Adicionar logout e proteção de rotas autenticadas
- Criar seed de dados para facilitar testes

## Licença

Sem licença definida até o momento.
