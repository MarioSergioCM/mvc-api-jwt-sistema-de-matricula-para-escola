<?php
namespace controller;

use service\AlunoService;


class Aluno {

    private AlunoService $service;


    public function __construct(){
        $this->service = new AlunoService();
    }


    public function logar($email, $senha) {
        $token = $this->service->autenticar($email, $senha);
        return ["token" => $token];
    }



    public function listar(){

        $resultado = $this->service->listarAlunosService();
        return $resultado;
    }

    public function inserir($cpf, $nome, $data_nascimento, $email, $endereco, $senha){

        $resultado = $this->service->inserirService($cpf, $nome, $data_nascimento, $email, $endereco, $senha);
        return $resultado;
    }

    public function listarAluno($cpf){
        $resultado = $this->service->listarAlunoService($cpf);
        return $resultado;
    }

    public function deletar($cpf){
        $resultado = $this->service->deletarAlunoService($cpf);
        return $resultado;
        
    }

    public function alterar($cpf, $nome, $data_nascimento, $email, $endereco){
        $resultado = $this->service->alterarAlunoService($cpf, $nome, $data_nascimento, $email, $endereco);
        return $resultado;
        
    }

    public function alterarCampo($cpf, $coluna, $valor){
        $resultado = $this->service->alterarCampoService($cpf, $coluna, $valor);
        return $resultado;
    }



}