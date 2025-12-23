# 🚀 Meu Início na Jornada PHP

Este repositório documenta meus primeiros passos e exercícios práticos na linguagem de programação PHP. É um diário de bordo digital onde armazeno meu aprendizado sobre sintaxe básica, tipos de dados, manipulação de servidores e a fundamental interação com o ambiente web.

O objetivo é solidificar o conhecimento e acompanhar minha evolução no desenvolvimento backend com PHP.

---

### 📁 Estrutura do Projeto e Tópicos Abordados

O repositório está organizado em exercícios numerados, seguindo uma progressão lógica de aprendizado:

| Diretório/Arquivo | Descrição Principal | Tópicos Abordados |
| :--- | :--- | :--- |
| `ex000/index.php` | Primeiro "Olá, Mundo!" em PHP. | Sintaxe básica, tags `<?php ... ?>`, caracteres Unicode (`\u{1F30E}`). |
| `ex001/index.php` | Informações do Ambiente. | Função `phpinfo()`, que exibe a versão do PHP (8.2.12) e dados do servidor. |
| `ex002/index.php` | Manipulação de Data e Hora. | Funções `date_default_timezone_set()` e `date()` para formatar a hora e a data atual. |
| `ex003/index.php` | Tipos Primitivos e POO Inicial. | Declaração de variáveis, inspeção de tipos com `var_dump()` (int, float, array) e o primeiro contato com a declaração de classes (`class Pessoa`). |
| `formulario_ex004/` | Interação com Formulários HTML. | Utilização do método `GET` para envio de dados através da URL. |
| `cad.php` | **Processamento de Formulário (Dados de Entrada)**. | Uso da superglobal `$_GET` para receber dados e lógica de tratamento de valores ausentes/vazios. |

---

### 💡 Destaque: A Coalescência Nula e a Correção

O exercício `cad.php` apresentou um desafio comum: como lidar com campos de formulário que são deixados em branco pelo usuário.

* **O Problema do `??`:** O operador de coalescência nula (`??`) só funciona para chaves que são `null` ou inexistentes. Quando um campo é deixado em branco, o formulário envia uma **string vazia (`""`)**, e o operador `??` falha, exibindo o vazio.

* **Solução Implementada (Melhor Prática):** Substituímos o operador `??` pelo operador ternário (`? :`) combinado com a função `!empty()`. Isso garante que o valor padrão seja exibido se o campo estiver vazio, for `null` ou for inexistente.

    ```php
    // Código Corrigido e Robusto
    $name = !empty($_GET["name"]) ? $_GET["name"] : "Ausência de nome";
    $lastName = !empty($_GET["lastName"]) ? $_GET["lastName"] : "Ausência de Sobrenome";
    ```

---
