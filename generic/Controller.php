<?php

namespace generic;

use Throwable;
use Exception;

class Controller
{
    private $rotas;

    public function __construct()
    {
        $this->rotas = new Rotas();
    }

    public function verificarChamadas($rota)
    {
        // 1. Define que a resposta é JSON
        header("Content-Type: application/json; charset=utf-8");

        try {
            // 2. Tenta executar a rota
            $dados = $this->rotas->executar($rota);

            // 3. Se deu certo: Cria o retorno de sucesso e IMPRIME
            $retorno = new Retorno($dados, null);
            echo json_encode($retorno);

        } catch (Throwable $e) {
            // 4. Se deu erro (Senha errada, SQL, Rota não existe):
            
            // Forçamos um código de erro HTTP (opcional, mas recomendado)
            // Se for erro de login/permissão, geralmente é 401 ou 403. 
            // Para erros genéricos, usamos 400.
            http_response_code(400); 
            
            // Cria o retorno de erro e IMPRIME
            $retorno = new Retorno(null, $e->getMessage());
            echo json_encode($retorno);
        }
    }
}