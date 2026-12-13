<?php

declare(strict_types=1);

namespace UtiliProBR\ValidadoresBR;

/**
 * Validação e geração de CPF e CNPJ (inclui o CNPJ alfanumérico)
 * para testes e desenvolvimento. Todos os números gerados são
 * fictícios e servem apenas para testes.
 */
final class ValidadoresBR
{
    private static function limpar(string $valor): string
    {
        return strtoupper((string) preg_replace('/[^0-9a-zA-Z]/', '', $valor));
    }

    private static function todosIguais(string $s): bool
    {
        return $s !== '' && str_repeat($s[0], strlen($s)) === $s;
    }

    /* ---------------- CPF ---------------- */

    private static function digitoCPF(string $base9): int
    {
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += (int) $base9[$i] * (10 - $i);
        }
        $d = ($soma * 10) % 11;
        return $d === 10 ? 0 : $d;
    }

    public static function validarCPF(string $cpf): bool
    {
        $s = self::limpar($cpf);
        if (strlen($s) !== 11 || !ctype_digit($s) || self::todosIguais($s)) {
            return false;
        }
        if (self::digitoCPF(substr($s, 0, 9)) !== (int) $s[9]) {
            return false;
        }
        $base10 = substr($s, 0, 10);
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += (int) $base10[$i] * (11 - $i);
        }
        $d = ($soma * 10) % 11;
        if ($d === 10) {
            $d = 0;
        }
        return $d === (int) $s[10];
    }

    public static function formatarCPF(string $cpf): string
    {
        $s = self::limpar($cpf);
        if (strlen($s) !== 11) {
            return $cpf;
        }
        return substr($s, 0, 3) . '.' . substr($s, 3, 3) . '.' . substr($s, 6, 3) . '-' . substr($s, 9, 2);
    }

    public static function gerarCPF(bool $formatado = true): string
    {
        do {
            $base = '';
            for ($i = 0; $i < 9; $i++) {
                $base .= (string) random_int(0, 9);
            }
        } while (self::todosIguais($base));

        $base10 = $base . self::digitoCPF($base);
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += (int) $base10[$i] * (11 - $i);
        }
        $d2 = ($soma * 10) % 11;
        if ($d2 === 10) {
            $d2 = 0;
        }
        $completo = $base10 . $d2;
        return $formatado ? self::formatarCPF($completo) : $completo;
    }

    /* ---------------- CNPJ (numérico e alfanumérico) ---------------- */

    // No CNPJ alfanumérico, cada caractere vale (código ASCII - 48):
    // '0'-'9' -> 0-9, 'A'-'Z' -> 17-42.
    private static function digitoCNPJ(string $base, array $pesos): int
    {
        $soma = 0;
        foreach ($pesos as $i => $peso) {
            $soma += (ord($base[$i]) - 48) * $peso;
        }
        $resto = $soma % 11;
        return $resto < 2 ? 0 : 11 - $resto;
    }

    public static function validarCNPJ(string $cnpj): bool
    {
        $s = self::limpar($cnpj);
        if (strlen($s) !== 14 || self::todosIguais($s)) {
            return false;
        }
        // Os dois dígitos verificadores são sempre numéricos.
        if (!ctype_digit($s[12]) || !ctype_digit($s[13])) {
            return false;
        }
        $pesosDv1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $pesosDv2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        if (self::digitoCNPJ(substr($s, 0, 12), $pesosDv1) !== (int) $s[12]) {
            return false;
        }
        return self::digitoCNPJ(substr($s, 0, 13), $pesosDv2) === (int) $s[13];
    }

    public static function formatarCNPJ(string $cnpj): string
    {
        $s = self::limpar($cnpj);
        if (strlen($s) !== 14) {
            return $cnpj;
        }
        return substr($s, 0, 2) . '.' . substr($s, 2, 3) . '.' . substr($s, 5, 3)
            . '/' . substr($s, 8, 4) . '-' . substr($s, 12, 2);
    }

    public static function gerarCNPJ(bool $formatado = true, bool $alfanumerico = false): string
    {
        $chars = $alfanumerico
            ? '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'
            : '0123456789';
        do {
            $base = '';
            for ($i = 0; $i < 12; $i++) {
                $base .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (self::todosIguais($base));

        $pesosDv1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $pesosDv2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $d1 = self::digitoCNPJ($base, $pesosDv1);
        $d2 = self::digitoCNPJ($base . $d1, $pesosDv2);
        $completo = $base . $d1 . $d2;
        return $formatado ? self::formatarCNPJ($completo) : $completo;
    }
}
