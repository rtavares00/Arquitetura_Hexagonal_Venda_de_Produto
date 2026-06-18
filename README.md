# LOJA_VENDE_PRODUTO

Projeto didático em **PHP** que demonstra, na prática, a **Arquitetura Hexagonal** (também conhecida como _Ports & Adapters_). O domínio modelado é simples e propositalmente enxuto — uma loja que **vende um produto** e dá baixa no estoque — para que o foco fique na **organização das camadas** e na **inversão de dependências**, e não nas regras de negócio.

---

## 🎯 Objetivo

Mostrar como isolar a **regra de negócio** (domínio) das **tecnologias de infraestrutura** (banco de dados, memória, API, etc.), de forma que o núcleo da aplicação não dependa de detalhes externos. O domínio define **o que** precisa (portas/interfaces) e a infraestrutura fornece **como** isso é feito (adaptadores/implementações).

---

## 🧩 O que é Arquitetura Hexagonal?

A ideia central é que a aplicação seja "plugável": o núcleo (domínio + casos de uso) conversa com o mundo externo apenas através de **portas** (interfaces). Quem implementa essas portas são os **adaptadores**.

```
        ┌─────────────────────────────────────────────┐
        │                  index.php                   │
        │        (Composition Root / Driver)           │
        └───────────────────┬─────────────────────────┘
                            │ injeta dependências
                            ▼
        ┌─────────────────────────────────────────────┐
        │                  USE CASE                    │
        │              VenderProduto                   │
        │   (orquestra o fluxo, depende da PORTA)      │
        └───────────────────┬─────────────────────────┘
                            │ usa
              ┌─────────────┴──────────────┐
              ▼                            ▼
   ┌────────────────────┐      ┌───────────────────────────┐
   │       DOMAIN       │      │           PORT             │
   │      Produto       │      │   ProdutoRepository (IF)   │
   │  (regra de venda)  │      └─────────────┬─────────────┘
   └────────────────────┘                    │ implementa
                                             ▼
                              ┌───────────────────────────┐
                              │         ADAPTER            │
                              │ ProdutoRepositoryEmMemoria │
                              └───────────────────────────┘
```

Repare que a seta de dependência **sempre aponta para dentro**: o adaptador conhece a porta, mas a porta (e o domínio) não conhecem o adaptador. Isso é a **Inversão de Dependência** na prática.

---

## 📁 Estrutura do Projeto

```
LOJA_VENDE_PRODUTO/
├── index.php                  # Composition Root: monta e dispara o caso de uso
├── composer.json              # Definição do pacote e autoload PSR-4
└── src/
    ├── domain/                # Núcleo: regras de negócio puras
    │   ├── Produto.php             # Entidade com a regra de "vender"
    │   └── exceptions/
    │       ├── EstoqueInsuficienteException.php
    │       └── QuantidadeInvalidaException.php
    ├── port/                  # Contratos (interfaces) que o domínio exige
    │   └── ProdutoRepository.php
    ├── usecase/               # Orquestração do fluxo de aplicação
    │   └── VenderProduto.php
    └── adapter/               # Implementações concretas das portas
        └── ProdutoRepositoryEmMemoria.php
```

### Papel de cada camada

| Camada      | Arquivo                          | Responsabilidade                                                                 |
|-------------|----------------------------------|----------------------------------------------------------------------------------|
| **Domain**  | `Produto`                        | Entidade que contém a regra de negócio (`vender`) e protege seu próprio estado. |
| **Domain**  | `*Exception`                     | Erros de negócio expressivos (estoque insuficiente, quantidade inválida).       |
| **Port**    | `ProdutoRepository`              | Interface que define **o que** o caso de uso precisa de persistência.           |
| **Use Case**| `VenderProduto`                  | Orquestra o fluxo: busca o produto, vende, persiste e exibe o resultado.        |
| **Adapter** | `ProdutoRepositoryEmMemoria`     | Implementa a porta usando uma lista em memória com dados fake.                   |
| **Root**    | `index.php`                      | _Composition Root_: instancia o adaptador e injeta no caso de uso.              |

---

## ⚙️ Como funciona o fluxo de uma venda

1. `index.php` cria o adaptador `ProdutoRepositoryEmMemoria` (com produtos fake) e o injeta no caso de uso `VenderProduto`, junto com o **ID do produto** e a **quantidade** a vender.
2. `VenderProduto::performAction()`:
   - busca o `Produto` pelo ID, **através da porta** `ProdutoRepository`;
   - chama `$produto->vender($quantidade)` — onde mora a regra de negócio;
   - persiste o produto atualizado via `save()`;
   - exibe o resultado da venda.
3. A entidade `Produto` valida a operação e **lança exceções de domínio** se algo estiver errado:
   - `QuantidadeInvalidaException` → quantidade ≤ 0;
   - `EstoqueInsuficienteException` → quantidade maior que o estoque disponível.

### Dados fake disponíveis (em memória)

| ID | Produto                | Estoque |
|----|------------------------|---------|
| 1  | Teclado Mecânico       | 10      |
| 2  | Mouse Gamer            | 5       |
| 3  | Monitor 24 polegadas   | 8       |

---

## 🚀 Como executar

### Pré-requisitos

- **PHP 7.4+** (o código usa tipagem de propriedades e _typed properties_)
- **Composer** (para gerar o autoload PSR-4)

### Passos

```bash
# 1. Gerar o autoloader (caso a pasta vendor/ ainda não exista)
composer dump-autoload

# 2. Rodar a aplicação
php index.php
```

### Saída esperada

Com a configuração padrão de `index.php` (vender 2 unidades do produto de ID 1):

```
performAction()

Produto Vendido: Teclado Mecanico | Quantidade em Estoque (APÓS A VENDA): 8 | Quantidade Vendida: 2
```

> 💡 Altere o ID do produto e a quantidade vendida diretamente em [index.php](index.php) para experimentar outros cenários — inclusive os que disparam as exceções de domínio.

---

## 💎 Conceitos demonstrados

- **Ports & Adapters (Arquitetura Hexagonal)** — separação entre núcleo e infraestrutura.
- **Inversão de Dependência (DIP)** — o caso de uso depende de uma interface, não de uma implementação concreta.
- **Injeção de Dependência** — feita manualmente no _Composition Root_ (`index.php`).
- **Rich Domain Model** — a entidade `Produto` encapsula sua própria regra de negócio e estado, em vez de ser um simples saco de dados.
- **Exceções de domínio** — erros de negócio explícitos e com significado.
- **Autoload PSR-4** — organização de namespaces via Composer.

---

## 🔄 Extensibilidade

Por depender da porta `ProdutoRepository`, o caso de uso `VenderProduto` funciona com **qualquer** implementação. Para trocar a persistência em memória por um banco de dados real, basta:

1. Criar um novo adaptador (ex.: `ProdutoRepositoryMySQL`) implementando `ProdutoRepository`.
2. Trocar a instância em `index.php`.

O domínio e o caso de uso **permanecem intactos** — esse é justamente o ganho da arquitetura.

---

## 👤 Autor

**Rodrigo Tavares Ferreira**
