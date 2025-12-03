<?php

namespace generic;

use Exception;

class Rotas
{
    private $endpoints = [];

    public function __construct()
    {
        // rotas para o acesso as chamadas
        $this->endpoints = [

            "login" => new Acao([
                Acao::POST => new Endpoint("Aluno", "logar", false) 
            ]),

            "alunos" => new Acao([
                Acao::GET => new Endpoint("Aluno", "listar", false), 
            ]),

            "aluno" => new Acao([
                Acao::POST => new Endpoint("Aluno", "inserir", true), 
                Acao::GET => new Endpoint("Aluno", "listarAluno", false),
                Acao::DELETE => new Endpoint("Aluno", "deletar", true), 
                Acao::PUT => new Endpoint("Aluno", "alterar", true), 
                Acao::PATCH => new Endpoint("Aluno", "alterarCampo", true) 
            ])
        ];
    }

    public function executar($rota)
    {
        // 1. Verifica se a rota existe
        if (!isset($this->endpoints[$rota])) {
            throw new Exception("Erro 404: A rota '$rota' não existe.");
        }

        $endpoint = $this->endpoints[$rota];

        // 2. Apenas executa e retorna o resultado BRUTO (array ou objeto)
        // O Controller é quem vai colocar isso dentro do 'new Retorno()'
        return $endpoint->executar();
    }
}

/*Padrao REST

GET (Pegar/Ler)


POST (Enviar/Criar)


PUT (Colocar/Atualizar)


DELETE (Apagar)



*/
