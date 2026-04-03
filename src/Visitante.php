<?php

namespace App\Biblioteca;

class Visitante extends Usuario
{
    public function podePegarEmprestado(Livro $livro): bool
    {
        return false;
    }
}
