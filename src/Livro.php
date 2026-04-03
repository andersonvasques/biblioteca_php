<?php

namespace App\Biblioteca;

class Livro
{
    public function __construct(private string $titulo, private string $autor, private bool $disponivel = true) {}

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        if ($this->titulo != '') {
            $this->titulo = $titulo;
        }
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function setAutor(string $autor): void
    {
        if ($this->autor != '') {
            $this->autor = $autor;
        }
    }

    public function getDisponivel(): bool
    {
        return $this->disponivel;
    }

    public function setDisponivel(bool $disponivel): void
    {
        if (\is_bool($this->disponivel)) {
            $this->disponivel = $disponivel;
        }
    }
}
