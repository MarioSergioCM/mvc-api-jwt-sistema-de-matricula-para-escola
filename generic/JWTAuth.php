<?php

namespace generic;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTAuth
{
    // Esta é a chave secreta. Na vida real, nunca deve ser exposta assim, mas para o projeto serve.
    private string $key = "adlsfh ljslkdfjalskdfaljdhfj23480rfjehjH&#&*####jnaskfj3947*($$&&@_)jhdfbajhfawekjh@#$*$(#@jsfglkçsfjgcjoisfgghjki";

    public function criarChave($dados)
    {
        $hora = time();
        $payload = [
            'iat' => $hora,             // Issued At (Emitido em)
            'exp' => $hora + 180000,    // Expiration (Expira em) + 50 horas
            'uid' => $dados             // User ID (Dados do usuário)
        ];

        // Codifica o array em uma string JWT usando o algoritmo HS256
        $jwt = JWT::encode($payload, $this->key, 'HS256');
        return $jwt;
    }

    public function verificar()
    {
        try {
            // 1. Verifica se o cabeçalho Authorization existe
            if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
                http_response_code(406); // Not Acceptable
                return false;
            }

            // 2. Pega o token (Remove a palavra 'Bearer ')
            $autorizacao = $_SERVER['HTTP_AUTHORIZATION'];
            $token = str_replace('Bearer ', '', $autorizacao);

            // 3. Tenta decodificar usando a chave secreta
            $decodificar = JWT::decode($token, new Key($this->key, 'HS256'));
            
            // 4. Verifica se o token expirou (Opcional, pois o JWT::decode já lança erro se expirado, mas mal não faz)
            $hora = time();
            if ($hora > $decodificar->exp) {
                http_response_code(408); // Request Timeout
                return false;
            }

            // Retorna os dados do usuário (uid) se tudo der certo
            return $decodificar;

        } catch (Exception $e) {
            // Se a assinatura for inválida ou o token estiver errado
            http_response_code(401); // Unauthorized
            return false;
        }
    }
}