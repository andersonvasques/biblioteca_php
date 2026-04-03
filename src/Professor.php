<?php

namespace App\Biblioteca;

class Professor extends Usuario
{
    private const int QTD_PEGAR_LIVRO = 3;

    public function podePegarEmprestado(Livro $livro): bool
    {
        return $livro->getDisponivel() && count($this->livrosEmprestados) < self::QTD_PEGAR_LIVRO;
    }
}
