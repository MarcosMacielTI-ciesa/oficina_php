# Oficina PHP

Projeto educativo e interativo criado para demonstrar os fundamentos da linguagem PHP em uma aplicação pequena, organizada e responsiva.

## Objetivo

Apresentar conceitos básicos de PHP por meio de exemplos visuais e exercícios práticos, mantendo uma execução simples com XAMPP e sem frameworks ou banco de dados.

## Funcionalidades

- Página inicial com apresentação e navegação.
- Fundamentos: variáveis, tipos, operadores, condicionais, repetições, arrays e funções.
- Calculadora processada no PHP, com validação e tratamento de divisão por zero.
- Formulário com método POST, validação no servidor e proteção contra XSS.
- Página sobre o projeto.
- Interface responsiva com paleta em roxo e azul.

## Tecnologias

- PHP 8.2
- HTML5
- CSS3
- JavaScript não é necessário nesta versão

O projeto não utiliza banco de dados, Composer, frameworks ou bibliotecas externas.

## Estrutura

```text
oficina_php/
├── assets/
│   └── css/
│       └── style.css
├── includes/
│   ├── footer.php
│   ├── header.php
│   └── helpers.php
├── pages/
│   ├── calculadora.php
│   ├── formulario.php
│   ├── fundamentos.php
│   └── sobre.php
├── index.php
├── README.md
└── .gitignore
```

## Pré-requisitos

- XAMPP com Apache e PHP 8.2 ou versão compatível.
- Navegador moderno.

## Executar com XAMPP

1. Copie a pasta `oficina_php` para `C:\xampp\htdocs\`.
2. Inicie o Apache pelo painel do XAMPP.
3. Acesse:

   [http://localhost/oficina_php/](http://localhost/oficina_php/)

### Alternativa com servidor embutido do PHP

Abra o terminal na pasta do projeto (onde está `index.php`) e use um dos comandos abaixo.

No **PowerShell**, execute:

```powershell
C:\xampp\php\php.exe -S localhost:8000
```

No **Prompt de Comando (CMD)**, o comando é o mesmo:

```bat
C:\xampp\php\php.exe -S localhost:8000
```

Se o PHP estiver configurado no `PATH`, também é possível executar `php -S localhost:8000` nos dois terminais.

Em seguida, acesse [http://localhost:8000/](http://localhost:8000/).

Para encerrar o servidor, pressione `Ctrl+C` no terminal.

As páginas também podem ser acessadas diretamente em `http://localhost/oficina_php/pages/`.

## Segurança e validação

Os formulários são processados exclusivamente no servidor. Os valores exibidos são escapados com `htmlspecialchars()` por meio de um helper centralizado, e entradas inválidas recebem mensagens claras sem expor detalhes internos.

Esta versão não usa banco de dados, não grava dados enviados pelos usuários e não realiza autenticação.

## Limitações

Os exemplos são didáticos e não substituem práticas de produção, como proteção CSRF, controle de sessão ou políticas de cabeçalhos HTTP.

## Contexto da oficina

Este projeto foi criado durante uma oficina de PHP para praticar os primeiros conceitos da linguagem e evoluir um exercício inicial em uma aplicação educativa mais organizada.
