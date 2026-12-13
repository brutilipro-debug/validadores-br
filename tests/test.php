<?php

declare(strict_types=1);

require __DIR__ . '/../src/ValidadoresBR.php';

use UtiliProBR\ValidadoresBR\ValidadoresBR;

function check(bool $cond, string $label): void
{
    if (!$cond) {
        fwrite(STDERR, "FAIL: $label\n");
        exit(1);
    }
    echo "ok: $label\n";
}

check(ValidadoresBR::validarCPF('529.982.247-25'), 'CPF conhecido válido');
check(!ValidadoresBR::validarCPF('529.982.247-24'), 'CPF dígito errado rejeitado');
check(!ValidadoresBR::validarCPF('111.111.111-11'), 'CPF repetido rejeitado');
check(ValidadoresBR::validarCNPJ('11.222.333/0001-81'), 'CNPJ conhecido válido');
check(!ValidadoresBR::validarCNPJ('11.222.333/0001-82'), 'CNPJ dígito errado rejeitado');

for ($i = 0; $i < 200; $i++) {
    check(ValidadoresBR::validarCPF(ValidadoresBR::gerarCPF()), 'CPF gerado valida');
    check(ValidadoresBR::validarCNPJ(ValidadoresBR::gerarCNPJ()), 'CNPJ gerado valida');
    check(ValidadoresBR::validarCNPJ(ValidadoresBR::gerarCNPJ(true, true)), 'CNPJ alfanumérico gerado valida');
}

echo "All tests passed.\n";
