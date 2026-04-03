<?php

namespace App\Biblioteca;

use Exception;

class Bibliotecario
{
    public static function emprestarLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        if (!$livro->getDisponivel()) {
            throw new Exception('O livro não está disponível <br>');
        }

        if (!$usuario->podePegarEmprestado($livro)) {
            throw new Exception('O usuário não pode pegar o livro <br>');
        }

        if (!$estante->verificarLivro($livro)) {
            throw new Exception('O livro não está na estante <br>');
        }

        $usuario->adicionarLivroEmprestado($livro);
        $livro->setDisponivel(false);
        $estante->removerLivro($livro);

        return true;
    }

    public static function devolverLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        if ($livro->getDisponivel()) {
            throw new Exception('O livro não está disponível <br>');
        }

        if ($estante->buscarLivro($livro->getTitulo())) {
            throw new Exception('O livro está na estante <br>');
        }

        if (!\in_array($livro, $usuario->listarLivrosEmprestados())) {
            throw new Exception('O livro não está com o usuário <br>');
        }

        $usuario->removerLivroEmprestado($livro);
        $estante->adicionarLivro($livro);
        $livro->setDisponivel(true);

        return true;
    }
}
