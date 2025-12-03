<?php

namespace service;

use dao\mysql\AlunoDAO;
use generic\JWTAuth;
use stdClass;
use Exception;

class AlunoService extends AlunoDAO
{
    public function inserirService($cpf, $nome, $data_nascimento, $email, $endereco, $senha)
    {
        try {
            if (empty($cpf) || empty($nome) || empty($data_nascimento) || empty($email) || empty($endereco) || empty($senha)) {
                throw new Exception("Erro: É Obrigatório preencher todos os dados.");
            }

            $resultado = parent::inserir($cpf, $nome, $data_nascimento, $email, $endereco, $senha);

            if (empty($resultado)) {
                throw new Exception("Não foi possivel registrar o aluno");
            }

            return ["mensagem" => "Cadastrado com sucesso"];
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function listarAlunosService()
    {
        try {
            $resultado = parent::listarAlunos();
            if (empty($resultado)) {
                throw new Exception("Nenhum aluno foi registrado ainda");
            }
            return $resultado;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function listarAlunoService($cpf)
    {
        try {
            $resultado = parent::listarAluno($cpf);

            if (empty($resultado)) {
                throw new Exception("Aluno com CPF '$cpf' não encontrado.");
            }

            return $resultado;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function deletarAlunoService($cpf)
    {
        try {

            if (empty($cpf)) {
                throw new Exception("Erro: Você não preencheu todos os dados.");
            }

            $busca = parent::listarAluno($cpf);

            if (empty($busca)) {
                throw new Exception("Erro: CPF '$cpf' não encontrado para deletar.");
            }

            $resultado = parent::deletar($cpf);


            return ["mensagem" => "Deletado com sucesso"];
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function alterarAlunoService($cpf, $nome, $data_nascimento, $email, $endereco)
    {
        try {
            if (empty($cpf) || empty($nome) || empty($data_nascimento) || empty($email) || empty($endereco)) {
                throw new Exception("Erro: Você não preencheu todos os dados.");
            }

            $busca = parent::listarAluno($cpf);

            if (empty($busca)) {
                throw new Exception("Erro: CPF '$cpf' não encontrado para alteração.");
            }

            parent::alterar($cpf, $nome, $data_nascimento, $email, $endereco);

            return ["mensagem" => "Dados alterados com sucesso"];
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function alterarCampoService($cpf, $coluna, $valor)
    {
        try {

            if (empty($cpf) || empty($coluna) || empty($valor)) {
                throw new Exception("Erro: Voce nao preencheu todos os dados.");
            }

            $busca = parent::listarAluno($cpf);

            if (empty($busca)) {
                throw new Exception("Erro: CPF '$cpf' não encontrado para alteração.");
            }

            $resultado = parent::alterarCampo($cpf, $coluna, $valor);

            if (empty($resultado)) {
                throw new Exception("ServiceERRO: Erro ao alterar campo.");
            }


            return ["mensagem" => "Dado alterado com sucesso"];
        } catch (Exception $e) {
            throw $e;
        }
    }


    public function autenticar($email, $senha)
    {
        try {

            if (empty($email) || empty($senha)) {
                throw new Exception("Erro: Voce nao preencheu todos os dados.");
            }

            $rows = parent::verificaLogin($email, $senha);

            if ($rows) {
                $jwt = new JWTAuth();

                $objeto = new stdClass();
                $objeto->nome = $rows[0]["nome"];
                $objeto->email = $rows[0]["email"];
                return $jwt->criarChave(json_encode($objeto));
            }

            throw new Exception("Login ou Senha incorretos");
        } catch (Exception $e) {
            throw $e;
        }
    }
}
