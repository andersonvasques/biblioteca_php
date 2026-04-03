<?php

use App\Biblioteca\Aluno;
use App\Biblioteca\Bibliotecario;
use App\Biblioteca\Estante;
use App\Biblioteca\Livro;

require_once './vendor/autoload.php';

$livro1 = new Livro('Java para iniciantes', 'Anderson Vasques');
$livro2 = new Livro('Python para iniciantes', 'Anderson Vasques');
$livro3 = new Livro('PHP para iniciantes', 'Anderson Vasques');
$livro4 = new Livro('Javascript para iniciantes', 'Anderson Vasques');
$livro5 = new Livro('HTML para iniciantes', 'Anderson Vasques', false);

$estante = new Estante();

$estante->adicionarLivro($livro1);
$estante->adicionarLivro($livro2);
$estante->adicionarLivro($livro3);
$estante->adicionarLivro($livro4);
$estante->adicionarLivro($livro5);

$aluno1 = new Aluno('Anderson');
$aluno2 = new Aluno('João');

try {
    Bibliotecario::emprestarLivro($aluno1, $livro1, $estante);
    echo "Livro <strong>''{$livro1->getTitulo()}''</strong> emprestado para <strong>''{$aluno1->getNome()}''</strong> <br>";

    Bibliotecario::devolverLivro($aluno1, $livro1, $estante);
    echo "Livro <strong>''{$livro1->getTitulo()}''</strong> devolvido com sucesso <br>";

    Bibliotecario::emprestarLivro($aluno2, $livro1, $estante);
    echo "Livro <strong>''{$livro1->getTitulo()}''</strong> emprestado para <strong>''{$aluno1->getNome()}''</strong> <br>";

} catch (Exception $e) {
    echo 'Erro: ' . $e->getMessage() . '<br>';
}
