<?php

namespace App\Biblioteca;

abstract class Usuario
{
    public function __construct(
        protected string $nome,
        protected array $livrosEmprestados = []
    ) {}

    abstract public function podePegarEmprestado(Livro $livro): bool;

    public function adicionarLivroEmprestado(Livro $livro): void
    {
        if ($livro->getDisponivel() && $this->podePegarEmprestado($livro)) {
            $this->livrosEmprestados[] = $livro;
            $livro->setDisponivel(false);
        }
    }

    public function removerLivroEmprestado(Livro $livro): void
    {
        $this->livrosEmprestados = array_filter(
            $this->livrosEmprestados,
            fn ($livroAtual) => $livroAtual !== $livro
        );
    }

    public function listarLivrosEmprestados(): array
    {
        return $this->livrosEmprestados;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        if ($nome != '') {
            $this->nome = $nome;
        }
    }
}
