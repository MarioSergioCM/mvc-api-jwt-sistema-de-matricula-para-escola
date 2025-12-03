<?php

namespace generic;

use Exception;
use ReflectionMethod;
// Certifique-se de que o JWTAuth está acessível
use generic\JWTAuth; 

class Acao
{
    const POST = "POST";
    const GET = "GET";
    const PUT = "PUT";
    const PATCH = "PATCH";
    const DELETE = "DELETE";

    private $endpoint;

    public function __construct($endpoint = [])
    {
        $this->endpoint = $endpoint;
    }

    public function executar()
    {
        $end = $this->endpointMetodo();

        if ($end) {

            if($end->autenticar){
                $jwt = new JWTAuth();
                $decode = $jwt->verificar();
                
                if(!$decode){
                    throw new Exception("Acesso não autorizado. Token inválido ou ausente.");
                }
            }


            $reflectMetodo = new ReflectionMethod($end->classe, $end->execucao);
            $parametros = $reflectMetodo->getParameters();
            $returnParam = $this->getParam();

            if ($parametros) {
                $para = [];

                foreach ($parametros as $v) {
                    $name = $v->getName();

                    if (!isset($returnParam[$name])) {
                        throw new Exception("Parâmetro obrigatório ausente: $name");
                    }

                    $para[$name] = $returnParam[$name];
                }

                return $reflectMetodo->invokeArgs(new $end->classe(), $para);
            }

            return $reflectMetodo->invoke(new $end->classe());
        }
        
        throw new Exception("Método HTTP " . $_SERVER["REQUEST_METHOD"] . " não permitido para esta rota.");
    }


    private function endpointMetodo()
    {
        return isset($this->endpoint[$_SERVER["REQUEST_METHOD"]])
            ? $this->endpoint[$_SERVER["REQUEST_METHOD"]]
            : null;
    }

    private function getPost()
    {
        if ($_POST) {
            return $_POST;
        }
        return [];
    }

    private function getGet()
    {
        if ($_GET) {
            $get = $_GET;
            unset($get["param"]);
            return $get;
        }
        return [];
    }

    private function getInput()
    {
        $input = file_get_contents("php://input");

        if ($input) {
            return json_decode($input, true);
        }
        return [];
    }

    public function getParam()
    {
        return array_merge($this->getPost(), $this->getGet(), $this->getInput());
    }
}