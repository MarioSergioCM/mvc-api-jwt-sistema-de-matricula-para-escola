<?php

namespace generic;

class Retorno {
    public $erro;
    public $dados;
    
    public function __construct($dados = null, $erro = null) {
        $this->dados = $dados;
        $this->erro = $erro;
    }
}