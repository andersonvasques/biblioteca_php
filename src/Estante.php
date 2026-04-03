<?php

namespace App\Biblioteca;

class Estante
{
    private array $livros = [];

    public function adicionarLivro(Livro $livro): void
    {
        $this->livros[] = $livro;
    }

    public function removerLivro(Livro $livro): void
    {
        $this->livros = array_filter(
            $this->livros,
            function ($livroAtual) use ($livro) {
                return $livroAtual !== $livro;
            }
        );
    }

    public function verificarLivro(Livro $livro): bool
    {
        return \in_array($livro, $this->livros);
    }

    // Buscar livro por título.
    public function buscarLivro(string $titulo): ?Livro
    {
        foreach($this->livros as $livro) {
            if (str_contains(strtolower($livro->getTitulo()), strtolower($titulo))) {
                return $livro;
            }
        }

        return null;
    }

    // Listar livros disponíveis
    public function listarLivrosDisponiveis(): array
    {
        return array_filter(
            $this->livros,
            fn ($livroAtual) => $livroAtual->getDisponivel()
        );
    }
}
