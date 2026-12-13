# validadores-br

Validação e geração de **CPF** e **CNPJ** (inclui o novo **CNPJ alfanumérico**) em PHP, para testes e desenvolvimento, sem nenhuma dependência.

> Todos os números gerados são fictícios e servem apenas para testes e desenvolvimento. Para gerar números de teste direto no navegador, sem instalar nada, você pode [gerar CNPJ válido para testes](https://utiliprobr.com/gerador-de-cnpj) online.

## Instalação

```bash
composer require utiliprobr/validadores-br
```

## Uso

```php
<?php

use UtiliProBR\ValidadoresBR\ValidadoresBR;

ValidadoresBR::validarCPF('529.982.247-25');    // true
ValidadoresBR::gerarCPF();                      // CPF fictício, formato válido
ValidadoresBR::gerarCPF(false);                 // só os dígitos

ValidadoresBR::validarCNPJ('11.222.333/0001-81'); // true
ValidadoresBR::gerarCNPJ();                       // CNPJ numérico fictício válido
ValidadoresBR::gerarCNPJ(true, true);             // CNPJ alfanumérico fictício válido
```

## API

- `validarCPF(string $cpf): bool` — aceita com ou sem máscara.
- `gerarCPF(bool $formatado = true): string` — gera um CPF fictício com dígitos verificadores corretos.
- `formatarCPF(string $cpf): string` — aplica a máscara `000.000.000-00`.
- `validarCNPJ(string $cnpj): bool` — aceita CNPJ numérico e alfanumérico, com ou sem máscara.
- `gerarCNPJ(bool $formatado = true, bool $alfanumerico = false): string` — gera um CNPJ fictício válido.
- `formatarCNPJ(string $cnpj): string` — aplica a máscara `00.000.000/0000-00`.

## Como funciona

Os dígitos verificadores usam o algoritmo de **módulo 11** da Receita Federal. No CNPJ alfanumérico, cada caractere vale o seu código ASCII menos 48 (dígitos valem 0–9; letras A–Z valem 17–42) e os dois dígitos verificadores continuam numéricos.

## Licença

MIT
