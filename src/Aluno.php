<?php

namespace App\Biblioteca;

class Aluno extends Usuario
{
    private const QTD_PEGAR_LIVRO = 1;

    public function podePegarEmprestado(Livro $livro): bool
    {
        return $livro->getDisponivel() && count($this->livrosEmprestados) < self::QTD_PEGAR_LIVRO;
    }
}
