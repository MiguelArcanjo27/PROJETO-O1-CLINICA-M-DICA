<?php
namespace miguel\Clinica\Infraestrutura\Configuracoes;
use Exception;

class cpf
{
    private function validarECorrigirCpf(string $cpf): string
    {
        $cpf = $this->limparCpf($cpf);

        if (!$this->validarCpf($cpf)) {
            throw new InvalidArgumentException("CPF inválido");
        }

        return $cpf;
    }

    private function limparCpf(string $cpf): string
    {
        return preg_replace('/\D/', '', $cpf);
    }

    private function validarCpf(string $cpf): bool
    {
        // Precisa ter 11 dígitos
        if (strlen($cpf) !== 11) {
            return false;
        }

        // Bloqueia CPFs repetidos (11111111111, etc)
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }

        // Validação dos dígitos verificadores
        for ($t = 9; $t < 11; $t++) {
            $soma = 0;

            for ($i = 0; $i < $t; $i++) {
                $soma += $cpf[$i] * (($t + 1) - $i);
            }

            $digito = ((10 * $soma) % 11) % 10;

            if ($cpf[$t] != $digito) {
                return false;
            }
        }

        return true;
    }
}