<?php

namespace dao\mysql;

use dao\IAlunoDAO;
use generic\MysqlFactory;
use Exception;
use PDOException;

class AlunoDAO extends MysqlFactory implements IAlunoDAO
{
    public function listarAlunos()
    {
        try {
            $sql = "SELECT * FROM alunos";
            $resultado = $this->banco->query($sql);
            return $resultado->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar alunos: " . $e->getMessage());
        }
    }

    public function inserir($cpf, $nome, $data, $email, $endereco, $senha)
    {
        try {
            $sql = "INSERT INTO alunos (cpf, nome, data_nascimento, email, endereco, senha) VALUES('$cpf', '$nome', '$data', '$email', '$endereco', '$senha')";
            $resultado  = $this->banco->query($sql);
            return $resultado->rowCount();
        } catch (PDOException $e) {
            throw new Exception("Erro ao inserir aluno: " . $e->getMessage());
        }
    }

    public function listarAluno($cpf)
    {
        try {
            $sql = "SELECT * FROM alunos where cpf = '$cpf' ";
            $resultado = $this->banco->query($sql);
            return $resultado->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar aluno: " . $e->getMessage());
        }
    }

    public function alterar($cpf, $nome, $data, $email, $endereco)
    {
        try {
            $sql = "UPDATE alunos SET 
                        nome = '$nome', 
                        data_nascimento = '$data', 
                        email = '$email', 
                        endereco = '$endereco' 
                    WHERE cpf = '$cpf' "; 
            $resultado = $this->banco->query($sql);
            return $resultado->rowCount();
        } catch (PDOException $e) {
            throw new Exception("Erro ao alterar aluno: " . $e->getMessage());
        }
    }

    public function deletar($cpf)
    {
        try {
            $sql = "DELETE FROM alunos where cpf = '$cpf' ";
            $resultado = $this->banco->query($sql);
            return $resultado->rowCount();
        } catch (PDOException $e) {
            throw new Exception("Erro ao deletar aluno: " . $e->getMessage());
        }
    }

    public function alterarCampo($cpf, $coluna, $valor)
    {
        try {
            $sql = "UPDATE alunos SET $coluna = '$valor' WHERE cpf = '$cpf' "; 
            $resultado = $this->banco->query($sql);
            return $resultado->rowCount();
        } catch (PDOException $e) {
            throw new Exception("Erro ao alterar campo: " . $e->getMessage());
        }
    }

    public function verificaLogin($email, $senha)
    {
        try {
            $sql = "SELECT * FROM alunos WHERE email = '$email' AND senha = '$senha'";      
            $resultado = $this->banco->query($sql);
            return $resultado->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Erro ao verificar login: " . $e->getMessage());
        }
    }
}