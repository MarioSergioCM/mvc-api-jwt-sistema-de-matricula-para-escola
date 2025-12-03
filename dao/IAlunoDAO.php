<?php
namespace dao;

interface IAlunoDAO{

    public function listarAlunos();
    public function inserir($cpf, $nome, $data, $email, $endereco, $senha);
    public function listarAluno($cpf);
    public function alterar($cpf, $nome, $data, $email, $endereco);
    public function deletar($cpf);
    public function alterarCampo($cpf, $coluna, $valor);
    public function verificaLogin($email, $senha);
}